<?php

namespace App\Console\Commands;

use App\Models\AiVideo;
use App\Models\YoutubeChannel;
use App\Services\YouTubeService;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Throwable;

class ProcessAiVideo extends Command
{
    protected $signature = 'ai-video:process {videoId}';
    protected $description = 'Generate an AI video and optionally upload it to YouTube';

    public function handle(YouTubeService $youtube): int
    {
        $video = AiVideo::find($this->argument('videoId'));
        if (!$video) {
            return self::FAILURE;
        }

        try {
            $video->update([
                'status' => 'generating',
                'progress_message' => 'Generating AI script, visuals, voiceover & rendering MP4...',
                'error_message' => null,
            ]);

            $dir = storage_path('app/public/ai-videos');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $fileName = 'ai_video_' . $video->id . '_' . time() . '.mp4';
            $outputPath = $dir . '/' . $fileName;
            $metaPath = $dir . '/meta_' . $video->id . '.json';
            $scriptPath = null;

            $args = [
                'python3',
                base_path('scripts/generate_ai_video.py'),
                '--genre', $video->genre,
                '--topic', (string) ($video->topic ?? ''),
                '--format', $video->format ?: 'landscape',
                '--output', $outputPath,
                '--meta-output', $metaPath,
                '--api-key', (string) config('services.pollinations.key'),
            ];

            if (!empty($video->custom_script)) {
                $scriptPath = $dir . '/script_' . $video->id . '.txt';
                file_put_contents($scriptPath, $video->custom_script);
                $args[] = '--script-file';
                $args[] = $scriptPath;
            }

            $process = new Process($args);
            $process->setTimeout(7200);
            $process->run();

            if ($scriptPath) {
                @unlink($scriptPath);
            }

            if (!$process->isSuccessful() || !file_exists($outputPath)) {
                throw new \RuntimeException('Video generation failed: ' . trim($process->getErrorOutput() ?: $process->getOutput()));
            }

            $meta = file_exists($metaPath) ? json_decode(file_get_contents($metaPath), true) : [];
            @unlink($metaPath);

            $thumbMeta = is_array($meta) ? ($meta['thumbnail'] ?? null) : null;
            $thumbName = null;
            if (is_string($thumbMeta) && is_file($thumbMeta)) {
                $thumbName = 'ai_video_' . $video->id . '_' . time() . '_thumb.jpg';
                @rename($thumbMeta, $dir . '/' . $thumbName);
                if (!is_file($dir . '/' . $thumbName) && is_file($thumbMeta)) {
                    @copy($thumbMeta, $dir . '/' . $thumbName);
                }
            } else {
                $guess = preg_replace('/\.mp4$/i', '_thumb.jpg', $outputPath);
                if (is_string($guess) && is_file($guess)) {
                    $thumbName = basename($guess);
                }
            }

            $video->update([
                'title' => $meta['title'] ?? ucfirst($video->genre) . ' AI Video',
                'description' => $meta['description'] ?? 'Generated with AI Video Studio',
                'tags' => $meta['tags'] ?? [$video->genre, 'ai', 'shorts'],
                'video_path' => 'ai-videos/' . $fileName,
            ]);

            if ($video->auto_upload) {
                $channel = YoutubeChannel::where('user_id', $video->user_id)->first();
                if ($channel) {
                    $video->update([
                        'status' => 'uploading',
                        'progress_message' => 'Uploading video to YouTube channel (' . $channel->channel_title . ')...',
                    ]);

                    $uploaded = $youtube->uploadVideo(
                        $channel,
                        $outputPath,
                        $video->title,
                        $video->description,
                        $video->tags ?? [],
                        $video->privacy ?: 'public'
                    );

                    $thumbPath = $thumbName ? ($dir . '/' . $thumbName) : null;
                    if ($thumbPath && is_file($thumbPath)) {
                        $video->update(['progress_message' => 'Uploading custom YouTube thumbnail...']);
                        $youtube->uploadThumbnail($channel, $uploaded['id'], $thumbPath);
                    }

                    // Keep local MP4 so the same video can still be posted to Facebook / TikTok
                    $video->update([
                        'status' => 'completed',
                        'progress_message' => 'Published to YouTube!',
                        'youtube_video_id' => $uploaded['id'],
                        'youtube_url' => $uploaded['url'],
                    ]);
                } else {
                    $video->update([
                        'status' => 'completed',
                        'progress_message' => 'Video generated! Connect YouTube to auto-upload.',
                    ]);
                }
            } else {
                $video->update([
                    'status' => 'completed',
                    'progress_message' => 'Video generated and ready to download or upload.',
                ]);
            }

            return self::SUCCESS;
        } catch (Throwable $e) {
            $video->update([
                'status' => 'failed',
                'progress_message' => 'Failed',
                'error_message' => $e->getMessage(),
            ]);

            return self::FAILURE;
        }
    }
}
