<?php

namespace App\Services;

use App\Models\TiktokAccount;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TikTokService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.tiktok.client_key'))
            && !empty(config('services.tiktok.client_secret'));
    }

    public function getRedirectUri(): string
    {
        return config('services.tiktok.redirect') ?: route('tiktok.callback');
    }

    public function getAuthUrl(string $state): string
    {
        $params = http_build_query([
            'client_key' => config('services.tiktok.client_key'),
            'scope' => 'user.info.basic,user.info.profile,video.upload,video.publish',
            'response_type' => 'code',
            'redirect_uri' => $this->getRedirectUri(),
            'state' => $state,
        ]);

        return 'https://www.tiktok.com/v2/auth/authorize/?' . $params;
    }

    public function handleCallback(string $code, int $userId): TiktokAccount
    {
        $tokenRes = Http::asForm()->post('https://open.tiktokapis.com/v2/oauth/token/', [
            'client_key' => config('services.tiktok.client_key'),
            'client_secret' => config('services.tiktok.client_secret'),
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $this->getRedirectUri(),
        ]);

        if (!$tokenRes->successful()) {
            throw new RuntimeException('Failed to exchange TikTok OAuth code: ' . $tokenRes->body());
        }

        $data = $tokenRes->json();
        $accessToken = $data['access_token'] ?? null;
        if (!$accessToken) {
            throw new RuntimeException('No TikTok access token returned.');
        }

        $existing = TiktokAccount::where('user_id', $userId)->first();
        $openId = $data['open_id'] ?? $existing?->open_id;
        $displayName = 'TikTok Account';
        $avatar = null;

        $username = $existing?->username;
        $userRes = Http::withToken($accessToken)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->get('https://open.tiktokapis.com/v2/user/info/', [
                'fields' => 'open_id,display_name,avatar_url,username',
            ]);

        if ($userRes->successful() && ($userRes->json('error.code') ?? 'ok') === 'ok') {
            $u = $userRes->json('data.user') ?? [];
            $openId = $u['open_id'] ?? $openId;
            $displayName = $u['display_name'] ?? $displayName;
            $avatar = $u['avatar_url'] ?? null;
            $username = $u['username'] ?? $username;
        } else {
            // username needs user.info.profile; fall back to basic fields
            $basicRes = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->get('https://open.tiktokapis.com/v2/user/info/', [
                    'fields' => 'open_id,display_name,avatar_url',
                ]);
            if ($basicRes->successful() && ($basicRes->json('error.code') ?? 'ok') === 'ok') {
                $u = $basicRes->json('data.user') ?? [];
                $openId = $u['open_id'] ?? $openId;
                $displayName = $u['display_name'] ?? $displayName;
                $avatar = $u['avatar_url'] ?? null;
            }
        }

        return TiktokAccount::updateOrCreate(
            ['user_id' => $userId],
            [
                'open_id' => $openId,
                'display_name' => $displayName,
                'username' => $username,
                'avatar_url' => $avatar,
                'access_token' => $accessToken,
                'refresh_token' => $data['refresh_token'] ?? $existing?->refresh_token,
                'expires_at' => isset($data['expires_in'])
                    ? now()->addSeconds((int) $data['expires_in'] - 60)
                    : now()->addHours(23),
                'refresh_expires_at' => isset($data['refresh_expires_in'])
                    ? now()->addSeconds((int) $data['refresh_expires_in'] - 60)
                    : null,
            ]
        );
    }

    public function profileUrl(TiktokAccount $account): ?string
    {
        $username = ltrim((string) ($account->username ?: ''), '@');
        if ($username === '') {
            return null;
        }

        return 'https://www.tiktok.com/@' . rawurlencode($username);
    }

    public function getValidAccessToken(TiktokAccount $account): string
    {
        if ($account->expires_at && $account->expires_at->isFuture()) {
            return $account->access_token;
        }

        if (!$account->refresh_token) {
            return $account->access_token;
        }

        $res = Http::asForm()->post('https://open.tiktokapis.com/v2/oauth/token/', [
            'client_key' => config('services.tiktok.client_key'),
            'client_secret' => config('services.tiktok.client_secret'),
            'grant_type' => 'refresh_token',
            'refresh_token' => $account->refresh_token,
        ]);

        if (!$res->successful()) {
            throw new RuntimeException('Failed to refresh TikTok token. Please reconnect TikTok.');
        }

        $data = $res->json();
        $account->update([
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'] ?? $account->refresh_token,
            'expires_at' => now()->addSeconds((int) ($data['expires_in'] ?? 86400) - 60),
            'refresh_expires_at' => isset($data['refresh_expires_in'])
                ? now()->addSeconds((int) $data['refresh_expires_in'] - 60)
                : $account->refresh_expires_at,
        ]);

        return $data['access_token'];
    }

    public function buildCaption(string $title): string
    {
        $title = trim($title);
        $tags = [];
        foreach (['#fyp', '#foryou'] as $tag) {
            if ($title === '' || !preg_match('/' . preg_quote($tag, '/') . '\\b/i', $title)) {
                $tags[] = $tag;
            }
        }

        $caption = trim($title . (count($tags) ? ' ' . implode(' ', $tags) : ''));

        return mb_substr($caption, 0, 2200);
    }

    public function uploadVideo(TiktokAccount $account, string $filePath, string $title): array
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException('Generated video file not found.');
        }

        $accessToken = $this->getValidAccessToken($account);
        $fileSize = filesize($filePath);
        $caption = $this->buildCaption($title);
        $sourceInfo = [
            'source' => 'FILE_UPLOAD',
            'video_size' => $fileSize,
            'chunk_size' => $fileSize,
            'total_chunk_count' => 1,
        ];

        $isDraft = false;
        $draftReason = null;

        // Direct Post sets caption/hashtags. Unaudited apps require a PRIVATE TikTok account.
        $initRes = Http::withToken($accessToken)
            ->withHeaders(['Content-Type' => 'application/json; charset=UTF-8'])
            ->post('https://open.tiktokapis.com/v2/post/publish/video/init/', [
                'post_info' => [
                    'title' => $caption,
                    'privacy_level' => config('services.tiktok.privacy_level', 'SELF_ONLY'),
                    'disable_duet' => false,
                    'disable_comment' => false,
                    'disable_stitch' => false,
                ],
                'source_info' => $sourceInfo,
            ]);

        $errorCode = $initRes->json('error.code');
        if (!$initRes->successful() || ($errorCode && $errorCode !== 'ok')) {
            $initRes = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json; charset=UTF-8'])
                ->post('https://open.tiktokapis.com/v2/post/publish/inbox/video/init/', [
                    'source_info' => $sourceInfo,
                ]);
            $errorCode = $initRes->json('error.code');
            $isDraft = true;
            $draftReason = 'Direct Post unavailable (set the TikTok account to Private for auto-post with captions). Draft sent to TikTok inbox instead — open each Inbox notification to publish.';
        }

        if (!$initRes->successful() || ($errorCode && $errorCode !== 'ok')) {
            $msg = $initRes->json('error.message') ?: $initRes->body();
            $code = $initRes->json('error.code') ?: 'unknown';
            if ($code === 'spam_risk_too_many_pending_share') {
                throw new RuntimeException(
                    'TikTok blocked the upload: too many unfinished inbox drafts (max 5). Open the TikTok app Inbox, publish or dismiss the pending drafts, then try again.'
                );
            }
            throw new RuntimeException('TikTok upload init failed: ' . $msg . ' (' . $code . ')');
        }

        $publishId = $initRes->json('data.publish_id');
        $uploadUrl = $initRes->json('data.upload_url');
        if (!$publishId || !$uploadUrl) {
            throw new RuntimeException('TikTok did not return publish_id/upload_url: ' . $initRes->body());
        }

        $binary = file_get_contents($filePath);
        $uploadRes = Http::withHeaders([
            'Content-Type' => 'video/mp4',
            'Content-Length' => (string) $fileSize,
            'Content-Range' => 'bytes 0-' . ($fileSize - 1) . '/' . $fileSize,
        ])
            ->timeout(600)
            ->withBody($binary, 'video/mp4')
            ->put($uploadUrl);

        if (!$uploadRes->successful()) {
            throw new RuntimeException('TikTok video binary upload failed: ' . $uploadRes->body());
        }

        $url = $this->profileUrl($account);
        $status = $this->waitForPublishStatus($accessToken, $publishId);
        if (!empty($status['post_id']) && $account->username) {
            $url = 'https://www.tiktok.com/@' . rawurlencode(ltrim($account->username, '@'))
                . '/video/' . $status['post_id'];
            $isDraft = false;
            $draftReason = null;
        } elseif (($status['status'] ?? null) === 'SEND_TO_USER_INBOX') {
            $isDraft = true;
            $draftReason = $draftReason ?: 'Draft is in your TikTok Inbox — open the notification in the TikTok app to finish posting.';
        }

        return [
            'id' => $publishId,
            'url' => $url,
            'draft' => $isDraft,
            'draft_reason' => $draftReason,
            'caption' => $caption,
            'status' => $status['status'] ?? null,
        ];
    }

    protected function waitForPublishStatus(string $accessToken, string $publishId, int $attempts = 8): array
    {
        $last = ['status' => null, 'post_id' => null];

        for ($i = 0; $i < $attempts; $i++) {
            if ($i > 0) {
                usleep(750000);
            }

            $res = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json; charset=UTF-8'])
                ->post('https://open.tiktokapis.com/v2/post/publish/status/fetch/', [
                    'publish_id' => $publishId,
                ]);

            if (!$res->successful() || ($res->json('error.code') ?? 'ok') !== 'ok') {
                continue;
            }

            $data = $res->json('data') ?? [];
            $status = $data['status'] ?? null;
            $postIds = $data['publicaly_available_post_id'] ?? [];
            $last = [
                'status' => $status,
                'post_id' => $postIds[0] ?? null,
            ];

            if (in_array($status, ['PUBLISH_COMPLETE', 'SEND_TO_USER_INBOX', 'FAILED'], true)) {
                break;
            }
        }

        return $last;
    }
}
