<?php

namespace App\Services;

use App\Models\FacebookPage;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FacebookService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.facebook.app_id'))
            && !empty(config('services.facebook.app_secret'));
    }

    public function getRedirectUri(): string
    {
        return config('services.facebook.redirect') ?: route('facebook.callback');
    }

    public function getAuthUrl(string $state): string
    {
        $params = [
            'client_id' => config('services.facebook.app_id'),
            'redirect_uri' => $this->getRedirectUri(),
            'state' => $state,
            'response_type' => 'code',
        ];

        // Prefer Login for Business config_id when set; otherwise classic scopes.
        $configId = config('services.facebook.config_id');
        if (!empty($configId)) {
            $params['config_id'] = $configId;
        } else {
            $params['scope'] = implode(',', [
                'business_management',
                'pages_show_list',
                'pages_read_engagement',
                'pages_read_user_content',
                'pages_manage_posts',
                'pages_manage_engagement',
            ]);
        }

        return 'https://www.facebook.com/v21.0/dialog/oauth?' . http_build_query($params);
    }

    public function handleCallback(string $code, int $userId): FacebookPage
    {
        $tokenRes = Http::get('https://graph.facebook.com/v21.0/oauth/access_token', [
            'client_id' => config('services.facebook.app_id'),
            'client_secret' => config('services.facebook.app_secret'),
            'redirect_uri' => $this->getRedirectUri(),
            'code' => $code,
        ]);

        if (!$tokenRes->successful()) {
            throw new RuntimeException('Failed to exchange Facebook OAuth code: ' . $tokenRes->body());
        }

        $shortToken = $tokenRes->json('access_token');
        if (!$shortToken) {
            throw new RuntimeException('No Facebook access token returned.');
        }

        // Exchange for long-lived user token (~60 days)
        $longRes = Http::get('https://graph.facebook.com/v21.0/oauth/access_token', [
            'grant_type' => 'fb_exchange_token',
            'client_id' => config('services.facebook.app_id'),
            'client_secret' => config('services.facebook.app_secret'),
            'fb_exchange_token' => $shortToken,
        ]);

        $userToken = $longRes->successful()
            ? ($longRes->json('access_token') ?: $shortToken)
            : $shortToken;
        $expiresIn = (int) ($longRes->json('expires_in') ?? 5184000);

        $pages = $this->fetchManagedPages($userToken);
        if (empty($pages)) {
            $granted = $this->grantedPermissions($userToken);
            $hint = in_array('business_management', $granted, true)
                ? 'Make sure you select your Page during login and that you have Full control on it.'
                : 'Reconnect and approve business_management (required for Business Suite / New Pages Experience Pages).';

            throw new RuntimeException(
                'No Facebook Pages found for this account. ' . $hint
                . ' Granted: ' . (empty($granted) ? 'none' : implode(', ', $granted)) . '.'
            );
        }

        $page = $pages[0];
        $pageToken = $page['access_token'] ?? null;
        if (!$pageToken) {
            throw new RuntimeException('Facebook Page access token missing.');
        }

        return FacebookPage::updateOrCreate(
            ['user_id' => $userId],
            [
                'page_id' => $page['id'],
                'page_name' => $page['name'] ?? 'Facebook Page',
                'page_thumbnail' => $page['picture']['data']['url'] ?? null,
                'access_token' => $pageToken,
                'user_access_token' => $userToken,
                'expires_at' => now()->addSeconds(max(3600, $expiresIn - 60)),
            ]
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function fetchManagedPages(string $userToken): array
    {
        $pagesRes = Http::withToken($userToken)->get('https://graph.facebook.com/v21.0/me/accounts', [
            'fields' => 'id,name,access_token,picture',
            'limit' => 100,
        ]);

        if (!$pagesRes->successful()) {
            throw new RuntimeException('Failed to load Facebook Pages: ' . $pagesRes->body());
        }

        $pages = $pagesRes->json('data') ?? [];
        if (!empty($pages)) {
            return $pages;
        }

        // Some Business Suite setups return pages nested under /me instead.
        $meRes = Http::withToken($userToken)->get('https://graph.facebook.com/v21.0/me', [
            'fields' => 'id,accounts{id,name,access_token,picture}',
        ]);

        if ($meRes->successful()) {
            $nested = $meRes->json('accounts.data') ?? [];
            if (!empty($nested)) {
                return $nested;
            }
        }

        return [];
    }

    /**
     * @return list<string>
     */
    private function grantedPermissions(string $userToken): array
    {
        $res = Http::withToken($userToken)->get('https://graph.facebook.com/v21.0/me/permissions');
        if (!$res->successful()) {
            return [];
        }

        $granted = [];
        foreach ($res->json('data') ?? [] as $row) {
            if (($row['status'] ?? '') === 'granted' && !empty($row['permission'])) {
                $granted[] = $row['permission'];
            }
        }

        return $granted;
    }

    public function uploadVideo(FacebookPage $page, string $filePath, string $title, string $description): array
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException('Generated video file not found.');
        }

        $res = Http::timeout(600)
            ->attach('source', file_get_contents($filePath), basename($filePath))
            ->post('https://graph.facebook.com/v21.0/' . $page->page_id . '/videos', [
                'access_token' => $page->access_token,
                'title' => mb_substr($title, 0, 255),
                'description' => $description,
                'published' => 'true',
            ]);

        if (!$res->successful()) {
            throw new RuntimeException('Facebook Page upload failed: ' . $res->body());
        }

        $videoId = $res->json('id');
        if (!$videoId) {
            throw new RuntimeException('Facebook upload succeeded but no video ID was returned.');
        }

        return [
            'id' => $videoId,
            'url' => 'https://www.facebook.com/' . $page->page_id . '/videos/' . $videoId,
        ];
    }
}
