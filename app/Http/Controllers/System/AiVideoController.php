<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\AiVideo;
use App\Models\FacebookPage;
use App\Models\TiktokAccount;
use App\Models\YoutubeChannel;
use App\Services\FacebookService;
use App\Services\TikTokService;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class AiVideoController extends Controller
{
    public function index(YouTubeService $youtube, FacebookService $facebook, TikTokService $tiktok)
    {
        $youtubeChannel = YoutubeChannel::where('user_id', Auth::id())->first();
        $facebookPage = FacebookPage::where('user_id', Auth::id())->first();
        $tiktokAccount = TiktokAccount::where('user_id', Auth::id())->first();
        $youtubeConfigured = $youtube->isConfigured();
        $facebookConfigured = $facebook->isConfigured();
        $tiktokConfigured = $tiktok->isConfigured();
        $aiVideos = AiVideo::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('backend.system.ai-videos', compact(
            'youtubeChannel',
            'youtubeConfigured',
            'facebookPage',
            'facebookConfigured',
            'tiktokAccount',
            'tiktokConfigured',
            'aiVideos'
        ));
    }

    public function connectYoutube(YouTubeService $youtube)
    {
        if (!$youtube->isConfigured()) {
            return redirect()->route('ai-videos.index')->with(
                'error',
                'YouTube API credentials not configured yet. Add YOUTUBE_CLIENT_ID and YOUTUBE_CLIENT_SECRET to your .env file (Redirect URI: ' . $youtube->getRedirectUri() . ').'
            );
        }

        $state = Str::random(32);
        session(['youtube_oauth_state' => $state]);

        return redirect()->away($youtube->getAuthUrl($state));
    }

    public function youtubeCallback(Request $request, YouTubeService $youtube)
    {
        if ($request->filled('error')) {
            return redirect()->route('ai-videos.index')->with('error', 'YouTube connection cancelled: ' . $request->get('error'));
        }

        $expectedState = session()->pull('youtube_oauth_state');
        if (!$expectedState || $expectedState !== $request->get('state')) {
            return redirect()->route('ai-videos.index')->with('error', 'Invalid OAuth state. Please try connecting YouTube again.');
        }

        if (!$request->filled('code')) {
            return redirect()->route('ai-videos.index')->with('error', 'Missing authorization code from Google.');
        }

        try {
            $channel = $youtube->handleCallback($request->get('code'), Auth::id());
            return redirect()->route('ai-videos.index')->with('status', 'Connected to YouTube channel: ' . $channel->channel_title);
        } catch (Throwable $e) {
            return redirect()->route('ai-videos.index')->with('error', 'YouTube connection failed: ' . $e->getMessage());
        }
    }

    public function disconnectYoutube()
    {
        YoutubeChannel::where('user_id', Auth::id())->delete();
        return redirect()->route('ai-videos.index')->with('status', 'Disconnected YouTube channel.');
    }

    public function connectFacebook(FacebookService $facebook)
    {
        if (!$facebook->isConfigured()) {
            return redirect()->route('ai-videos.index')->with(
                'error',
                'Facebook API credentials not configured. Add FACEBOOK_APP_ID and FACEBOOK_APP_SECRET to .env (Redirect URI: ' . $facebook->getRedirectUri() . ').'
            );
        }

        $state = Str::random(32);
        session(['facebook_oauth_state' => $state]);

        return redirect()->away($facebook->getAuthUrl($state));
    }

    public function facebookCallback(Request $request, FacebookService $facebook)
    {
        if ($request->filled('error')) {
            return redirect()->route('ai-videos.index')->with('error', 'Facebook connection cancelled: ' . $request->get('error'));
        }

        $expectedState = session()->pull('facebook_oauth_state');
        if (!$expectedState || $expectedState !== $request->get('state')) {
            return redirect()->route('ai-videos.index')->with('error', 'Invalid OAuth state. Please try connecting Facebook again.');
        }

        if (!$request->filled('code')) {
            return redirect()->route('ai-videos.index')->with('error', 'Missing authorization code from Facebook.');
        }

        try {
            $page = $facebook->handleCallback($request->get('code'), Auth::id());
            return redirect()->route('ai-videos.index')->with('status', 'Connected to Facebook Page: ' . $page->page_name);
        } catch (Throwable $e) {
            return redirect()->route('ai-videos.index')->with('error', 'Facebook connection failed: ' . $e->getMessage());
        }
    }

    public function disconnectFacebook()
    {
        FacebookPage::where('user_id', Auth::id())->delete();
        return redirect()->route('ai-videos.index')->with('status', 'Disconnected Facebook Page.');
    }

    public function connectTiktok(TikTokService $tiktok)
    {
        if (!$tiktok->isConfigured()) {
            return redirect()->route('ai-videos.index')->with(
                'error',
                'TikTok API credentials not configured. Add TIKTOK_CLIENT_KEY and TIKTOK_CLIENT_SECRET to .env (Redirect URI: ' . $tiktok->getRedirectUri() . ').'
            );
        }

        $state = Str::random(32);
        session(['tiktok_oauth_state' => $state]);

        return redirect()->away($tiktok->getAuthUrl($state));
    }

    public function tiktokCallback(Request $request, TikTokService $tiktok)
    {
        if ($request->filled('error')) {
            return redirect()->route('ai-videos.index')->with('error', 'TikTok connection cancelled: ' . $request->get('error'));
        }

        $expectedState = session()->pull('tiktok_oauth_state');
        if (!$expectedState || $expectedState !== $request->get('state')) {
            return redirect()->route('ai-videos.index')->with('error', 'Invalid OAuth state. Please try connecting TikTok again.');
        }

        if (!$request->filled('code')) {
            return redirect()->route('ai-videos.index')->with('error', 'Missing authorization code from TikTok.');
        }

        try {
            $account = $tiktok->handleCallback($request->get('code'), Auth::id());
            return redirect()->route('ai-videos.index')->with('status', 'Connected to TikTok: ' . $account->display_name);
        } catch (Throwable $e) {
            return redirect()->route('ai-videos.index')->with('error', 'TikTok connection failed: ' . $e->getMessage());
        }
    }

    public function disconnectTiktok()
    {
        TiktokAccount::where('user_id', Auth::id())->delete();
        return redirect()->route('ai-videos.index')->with('status', 'Disconnected TikTok account.');
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'genre' => 'required|string|in:box_office,upcoming_movies,top_10_movies,actor_biography,filmy_news,song,horror,action,cartoon,comedy,custom',
            'topic' => 'nullable|string|max:160',
            'custom_script' => 'nullable|string|max:20000',
            'format' => 'nullable|string|in:shorts,landscape',
            'privacy' => 'nullable|string|in:public,unlisted,private',
            'auto_upload' => 'nullable|boolean',
        ]);

        $video = AiVideo::create([
            'user_id' => Auth::id(),
            'genre' => $validated['genre'],
            'topic' => $validated['topic'] ?? null,
            'custom_script' => $validated['custom_script'] ?? null,
            'format' => $validated['format'] ?? 'shorts',
            'privacy' => $validated['privacy'] ?? 'public',
            'auto_upload' => $request->boolean('auto_upload', false),
            'status' => 'queued',
            'progress_message' => 'Queued for AI video generation...',
        ]);

        // Under PHP-FPM, PHP_BINARY is php-fpm (cannot run artisan), so use the CLI binary in PHP_BINDIR
        $cli = PHP_BINDIR . '/php';
        $php = escapeshellarg(is_executable($cli) ? $cli : 'php');
        $artisan = escapeshellarg(base_path('artisan'));
        $log = escapeshellarg(storage_path('logs/ai-video.log'));
        exec(sprintf('%s %s ai-video:process %d >> %s 2>&1 &', $php, $artisan, $video->id, $log));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'video' => $video,
            ]);
        }

        return redirect()->route('ai-videos.index')->with('status', 'AI Video generation started!');
    }

    public function status()
    {
        $videos = AiVideo::where('user_id', Auth::id())
            ->latest()
            ->paginate(20)
            ->getCollection()
            ->map(function (AiVideo $v) {
                return [
                    'id' => $v->id,
                    'genre' => ucfirst($v->genre),
                    'topic' => $v->topic,
                    'custom_script' => $v->custom_script,
                    'title' => $v->title ?: ucfirst($v->genre) . ' AI Video',
                    'format' => $v->format,
                    'status' => $v->status,
                    'progress_message' => $v->progress_message,
                    'youtube_url' => $v->youtube_url,
                    'facebook_url' => $v->facebook_url,
                    'tiktok_url' => $v->tiktok_url,
                    'tiktok_publish_id' => $v->tiktok_publish_id,
                    'error_message' => $v->error_message,
                    'download_url' => $v->video_path ? route('ai-video.download', $v->id) : null,
                    'stream_url' => $v->video_path ? route('ai-video.stream', $v->id) : null,
                    'delete_file_url' => $v->video_path ? route('ai-video.delete-file', $v->id) : null,
                    'upload_url' => $v->video_path && !$v->youtube_url ? route('ai-video.upload', $v->id) : null,
                    'facebook_upload_url' => $v->video_path && !$v->facebook_url ? route('ai-video.upload-facebook', $v->id) : null,
                    'tiktok_upload_url' => $v->video_path && !$v->tiktok_url ? route('ai-video.upload-tiktok', $v->id) : null,
                    'created_at' => $v->created_at?->diffForHumans(),
                ];
            });

        return response()->json(['videos' => $videos]);
    }

    public function uploadExisting(AiVideo $aiVideo, YouTubeService $youtube)
    {
        if ($aiVideo->user_id !== Auth::id()) {
            abort(403);
        }

        $channel = YoutubeChannel::where('user_id', Auth::id())->first();
        if (!$channel) {
            return redirect()->route('ai-videos.index')->with('error', 'Please connect your YouTube channel first.');
        }

        $filePath = storage_path('app/public/' . $aiVideo->video_path);
        if (!$aiVideo->video_path || !file_exists($filePath)) {
            return redirect()->route('ai-videos.index')->with('error', 'Video file not found.');
        }

        try {
            $uploaded = $youtube->uploadVideo(
                $channel,
                $filePath,
                $aiVideo->title ?: ucfirst($aiVideo->genre) . ' AI Video',
                $aiVideo->description ?: 'Generated with AI Video Studio',
                $aiVideo->tags ?? [$aiVideo->genre, 'shorts'],
                $aiVideo->privacy ?: 'public'
            );

            $thumbPath = preg_replace('/\.mp4$/i', '_thumb.jpg', $filePath);
            if (is_string($thumbPath) && is_file($thumbPath)) {
                $youtube->uploadThumbnail($channel, $uploaded['id'], $thumbPath);
            }

            // Keep local MP4 so the same video can still be posted to Facebook / TikTok
            $aiVideo->update([
                'status' => 'completed',
                'progress_message' => 'Published to YouTube!',
                'youtube_video_id' => $uploaded['id'],
                'youtube_url' => $uploaded['url'],
                'error_message' => null,
            ]);

            return redirect()->route('ai-videos.index')->with('status', 'Video uploaded to YouTube: ' . $uploaded['url']);
        } catch (Throwable $e) {
            $aiVideo->update(['error_message' => $e->getMessage()]);
            return redirect()->route('ai-videos.index')->with('error', 'YouTube upload failed: ' . $e->getMessage());
        }
    }

    public function uploadFacebook(AiVideo $aiVideo, FacebookService $facebook)
    {
        if ($aiVideo->user_id !== Auth::id()) {
            abort(403);
        }

        $page = FacebookPage::where('user_id', Auth::id())->first();
        if (!$page) {
            return redirect()->route('ai-videos.index')->with('error', 'Please connect your Facebook Page first.');
        }

        $filePath = storage_path('app/public/' . $aiVideo->video_path);
        if (!$aiVideo->video_path || !file_exists($filePath)) {
            return redirect()->route('ai-videos.index')->with('error', 'Video file not found.');
        }

        try {
            $uploaded = $facebook->uploadVideo(
                $page,
                $filePath,
                $aiVideo->title ?: ucfirst($aiVideo->genre) . ' AI Video',
                $aiVideo->description ?: 'Generated with AI Video Studio'
            );

            $aiVideo->update([
                'status' => 'completed',
                'progress_message' => 'Published to Facebook Page!',
                'facebook_post_id' => $uploaded['id'],
                'facebook_url' => $uploaded['url'],
                'error_message' => null,
            ]);

            return redirect()->route('ai-videos.index')->with('status', 'Video uploaded to Facebook Page: ' . $uploaded['url']);
        } catch (Throwable $e) {
            $aiVideo->update(['error_message' => $e->getMessage()]);
            return redirect()->route('ai-videos.index')->with('error', 'Facebook upload failed: ' . $e->getMessage());
        }
    }

    public function uploadTiktok(AiVideo $aiVideo, TikTokService $tiktok)
    {
        if ($aiVideo->user_id !== Auth::id()) {
            abort(403);
        }

        $account = TiktokAccount::where('user_id', Auth::id())->first();
        if (!$account) {
            return redirect()->route('ai-videos.index')->with('error', 'Please connect your TikTok account first.');
        }

        $filePath = storage_path('app/public/' . $aiVideo->video_path);
        if (!$aiVideo->video_path || !file_exists($filePath)) {
            return redirect()->route('ai-videos.index')->with('error', 'Video file not found.');
        }

        try {
            $uploaded = $tiktok->uploadVideo(
                $account,
                $filePath,
                $aiVideo->title ?: $aiVideo->topic ?: (ucfirst($aiVideo->genre) . ' AI Video')
            );

            $isDraft = !empty($uploaded['draft']);
            $caption = $uploaded['caption'] ?? null;
            $aiVideo->update([
                'status' => 'completed',
                'progress_message' => $isDraft
                    ? ('TikTok inbox draft. Paste caption: ' . ($caption ?: '(none)'))
                    : 'Published to TikTok!',
                'tiktok_publish_id' => $uploaded['id'],
                'tiktok_url' => $uploaded['url'],
                'error_message' => null,
            ]);

            $statusMsg = $isDraft
                ? 'Draft sent to TikTok Inbox (title/hashtags cannot be set automatically while the account is public). '
                    . 'Open the Inbox notification, replace #TheRankingJournal with: '
                    . ($caption ?: 'title #fyp #foryou')
                    . ' — Or set the TikTok account to Private for auto captions.'
                : 'Video published to TikTok with caption: ' . ($caption ?: '');

            return redirect()->route('ai-videos.index')->with('status', $statusMsg);
        } catch (Throwable $e) {
            $aiVideo->update(['error_message' => $e->getMessage()]);
            return redirect()->route('ai-videos.index')->with('error', 'TikTok upload failed: ' . $e->getMessage());
        }
    }

    public function download(AiVideo $aiVideo)
    {
        if ($aiVideo->user_id !== Auth::id()) {
            abort(403);
        }

        $filePath = storage_path('app/public/' . $aiVideo->video_path);
        if (!$aiVideo->video_path || !file_exists($filePath)) {
            abort(404, 'Video file not found.');
        }

        $name = Str::slug($aiVideo->title ?: ('ai-' . $aiVideo->genre . '-video')) . '.mp4';
        return response()->download($filePath, $name);
    }

    public function deleteFile(AiVideo $aiVideo)
    {
        if ($aiVideo->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$aiVideo->video_path) {
            return redirect()->route('ai-videos.index')->with('error', 'No video file to delete.');
        }

        $filePath = storage_path('app/public/' . $aiVideo->video_path);
        if (is_file($filePath)) {
            @unlink($filePath);
        }

        $aiVideo->update(['video_path' => null]);

        return redirect()->route('ai-videos.index')->with('status', 'Video file deleted. Record kept.');
    }

    public function stream(AiVideo $aiVideo)
    {
        if ($aiVideo->user_id !== Auth::id()) {
            abort(403);
        }

        $filePath = storage_path('app/public/' . $aiVideo->video_path);
        if (!$aiVideo->video_path || !file_exists($filePath)) {
            abort(404, 'Video file not found.');
        }

        return response()->file($filePath, [
            'Content-Type' => 'video/mp4',
        ]);
    }

    public function bulkDelete(Request $request, YouTubeService $youtube)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $videos = AiVideo::where('user_id', Auth::id())
            ->whereIn('id', $validated['ids'])
            ->get();

        if ($videos->isEmpty()) {
            return redirect()->route('ai-videos.index')->with('error', 'No matching videos found.');
        }

        $channel = YoutubeChannel::where('user_id', Auth::id())->first();
        $deletedCount = 0;
        $ytDeleted = 0;
        $ytWarning = null;

        foreach ($videos as $video) {
            if ($video->youtube_video_id && $channel) {
                try {
                    $res = $youtube->deleteVideo($channel, $video->youtube_video_id);
                    if ($res['ok']) {
                        $ytDeleted++;
                    } elseif (!$ytWarning) {
                        $ytWarning = $res['error'];
                    }
                } catch (Throwable $e) {
                    if (!$ytWarning) {
                        $ytWarning = $e->getMessage();
                    }
                }
            }

            if ($video->video_path) {
                @unlink(storage_path('app/public/' . $video->video_path));
            }

            $video->delete();
            $deletedCount++;
        }

        $msg = "Deleted {$deletedCount} video(s)";
        if ($ytDeleted > 0) {
            $msg .= " ({$ytDeleted} also deleted from YouTube)";
        }
        $msg .= '.';

        $redirect = redirect()->route('ai-videos.index')->with('status', $msg);
        if ($ytWarning) {
            $redirect->with('error', $ytWarning);
        }

        return $redirect;
    }
}
