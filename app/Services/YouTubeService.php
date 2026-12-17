<?php

namespace App\Services;

use App\Models\YoutubeChannel;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class YouTubeService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.youtube.client_id'))
            && !empty(config('services.youtube.client_secret'));
    }

    public function getRedirectUri(): string
    {
        return config('services.youtube.redirect') ?: route('youtube.callback');
    }

    public function getAuthUrl(string $state): string
    {
        $params = http_build_query([
            'client_id' => config('services.youtube.client_id'),
            'redirect_uri' => $this->getRedirectUri(),
            'response_type' => 'code',
            'scope' => implode(' ', [
                'https://www.googleapis.com/auth/youtube.upload',
                'https://www.googleapis.com/auth/youtube.readonly',
                'https://www.googleapis.com/auth/youtube.force-ssl',
            ]),
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $state,
        ]);

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . $params;
    }

    public function handleCallback(string $code, int $userId): YoutubeChannel
    {
        $tokenRes = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.youtube.client_id'),
            'client_secret' => config('services.youtube.client_secret'),
            'redirect_uri' => $this->getRedirectUri(),
            'grant_type' => 'authorization_code',
        ]);

        if (!$tokenRes->successful()) {
            throw new RuntimeException('Failed to exchange YouTube OAuth code: ' . $tokenRes->body());
        }

        $tokenData = $tokenRes->json();
        $accessToken = $tokenData['access_token'] ?? null;
        if (!$accessToken) {
            throw new RuntimeException('No access token returned by Google.');
        }

        $channelRes = Http::withToken($accessToken)->get('https://www.googleapis.com/youtube/v3/channels', [
            'part' => 'snippet',
            'mine' => 'true',
        ]);

        $channelItem = $channelRes->successful() ? ($channelRes->json('items.0') ?? null) : null;
        $channelId = $channelItem['id'] ?? null;
        $channelTitle = $channelItem['snippet']['title'] ?? 'Connected YouTube Channel';
        $channelThumb = $channelItem['snippet']['thumbnails']['default']['url'] ?? null;

        $existing = YoutubeChannel::where('user_id', $userId)->first();

        return YoutubeChannel::updateOrCreate(
            ['user_id' => $userId],
            [
                'channel_id' => $channelId,
                'channel_title' => $channelTitle,
                'channel_thumbnail' => $channelThumb,
                'access_token' => $accessToken,
                'refresh_token' => $tokenData['refresh_token'] ?? $existing?->refresh_token,
                'expires_at' => isset($tokenData['expires_in'])
                    ? now()->addSeconds((int) $tokenData['expires_in'] - 60)
                    : now()->addMinutes(50),
            ]
        );
    }

    public function getValidAccessToken(YoutubeChannel $channel): string
    {
        if ($channel->expires_at && $channel->expires_at->isFuture()) {
            return $channel->access_token;
        }

        if (!$channel->refresh_token) {
            return $channel->access_token;
        }

        $res = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.youtube.client_id'),
            'client_secret' => config('services.youtube.client_secret'),
            'refresh_token' => $channel->refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        if (!$res->successful()) {
            throw new RuntimeException('Failed to refresh YouTube token. Please reconnect your YouTube channel.');
        }

        $data = $res->json();
        $channel->update([
            'access_token' => $data['access_token'],
            'expires_at' => now()->addSeconds((int) ($data['expires_in'] ?? 3500) - 60),
        ]);

        return $data['access_token'];
    }

    public function uploadVideo(
        YoutubeChannel $channel,
        string $filePath,
        string $title,
        string $description,
        array $tags = [],
        string $privacy = 'public'
    ): array {
        if (!file_exists($filePath)) {
            throw new RuntimeException('Generated video file not found.');
        }

        $accessToken = $this->getValidAccessToken($channel);
        $fileSize = filesize($filePath);

        $metadata = [
            'snippet' => [
                'title' => mb_substr($title, 0, 95),
                'description' => $description,
                'tags' => array_slice(array_values(array_filter($tags)), 0, 15),
                'categoryId' => '24', // Entertainment
            ],
            'status' => [
                'privacyStatus' => in_array($privacy, ['public', 'unlisted', 'private'], true) ? $privacy : 'public',
                'selfDeclaredMadeForKids' => false,
            ],
        ];

        // Step 1: Initiate resumable upload session
        $initRes = Http::withToken($accessToken)
            ->withHeaders([
                'X-Upload-Content-Length' => (string) $fileSize,
                'X-Upload-Content-Type' => 'video/mp4',
            ])
            ->post('https://www.googleapis.com/upload/youtube/v3/videos?uploadType=resumable&part=snippet,status', $metadata);

        if (!$initRes->successful()) {
            throw new RuntimeException('YouTube upload init failed: ' . $initRes->body());
        }

        $uploadUrl = $initRes->header('Location');
        if (!$uploadUrl) {
            throw new RuntimeException('YouTube did not return an upload Location header.');
        }

        // Step 2: Upload MP4 binary
        $videoBinary = file_get_contents($filePath);
        $uploadRes = Http::withToken($accessToken)
            ->timeout(300)
            ->withBody($videoBinary, 'video/mp4')
            ->put($uploadUrl);

        if (!$uploadRes->successful()) {
            throw new RuntimeException('YouTube video upload failed: ' . $uploadRes->body());
        }

        $data = $uploadRes->json();
        $videoId = $data['id'] ?? null;
        if (!$videoId) {
            throw new RuntimeException('YouTube upload succeeded but no video ID was returned.');
        }

        return [
            'id' => $videoId,
            'url' => 'https://www.youtube.com/watch?v=' . $videoId,
        ];
    }

    public function uploadThumbnail(YoutubeChannel $channel, string $videoId, string $thumbnailPath): bool
    {
        if (!$videoId || !is_file($thumbnailPath)) {
            return false;
        }

        $accessToken = $this->getValidAccessToken($channel);
        $mime = str_ends_with(strtolower($thumbnailPath), '.png') ? 'image/png' : 'image/jpeg';
        $binary = file_get_contents($thumbnailPath);
        if ($binary === false || $binary === '') {
            return false;
        }

        $res = Http::withToken($accessToken)
            ->timeout(120)
            ->withBody($binary, $mime)
            ->post('https://www.googleapis.com/upload/youtube/v3/thumbnails/set?videoId=' . urlencode($videoId));

        return $res->successful();
    }

    public function deleteVideo(YoutubeChannel $channel, string $videoId): array
    {
        $accessToken = $this->getValidAccessToken($channel);
        $res = Http::withToken($accessToken)->delete(
            'https://www.googleapis.com/youtube/v3/videos?id=' . urlencode($videoId)
        );

        if ($res->successful() || $res->status() === 404) {
            return ['ok' => true, 'error' => null];
        }

        $reason = $res->json('error.message') ?: ('HTTP ' . $res->status());

        return [
            'ok' => false,
            'error' => $res->status() === 403
                ? 'YouTube delete permission missing (' . $reason . ') — click Disconnect & Connect YouTube once to grant delete access.'
                : ('YouTube delete failed: ' . $reason),
        ];
    }
}
