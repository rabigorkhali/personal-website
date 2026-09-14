<?php

namespace App\Services;

use App\Models\ToolPageView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageViewTracker
{
    /**
     * Track a page view once per IP per hour. Refreshes in the same hour are ignored.
     *
     * @return array{total_views:int,unique_today:int,unique_hour:int,today_views:int,hour_views:int}
     */
    public function track(string $page, Request $request): array
    {
        $ip = (string) $request->ip();
        $ipHash = hash('sha256', $ip.'|'.config('app.key'));
        $hourBucket = now()->format('Y-m-d-H');
        $ua = substr((string) $request->userAgent(), 0, 255);

        DB::transaction(function () use ($page, $ipHash, $hourBucket, $ua) {
            $exists = ToolPageView::query()
                ->where('page', $page)
                ->where('ip_hash', $ipHash)
                ->where('hour_bucket', $hourBucket)
                ->lockForUpdate()
                ->exists();

            // Already counted this IP for this hour — do not increase views again
            if ($exists) {
                return;
            }

            ToolPageView::create([
                'page' => $page,
                'ip_hash' => $ipHash,
                'hour_bucket' => $hourBucket,
                'hits' => 1,
                'user_agent' => $ua,
            ]);
        });

        if (random_int(1, 50) === 1) {
            ToolPageView::query()
                ->where('created_at', '<', now()->subDays(90))
                ->delete();
        }

        return $this->stats($page);
    }

    /**
     * Each DB row = one unique IP for one hour. Counts never include refreshes.
     *
     * @return array{total_views:int,unique_today:int,unique_hour:int,today_views:int,hour_views:int}
     */
    public function stats(string $page): array
    {
        $todayPrefix = now()->format('Y-m-d');
        $hourBucket = now()->format('Y-m-d-H');

        $totalViews = (int) ToolPageView::query()->where('page', $page)->count();
        $todayViews = (int) ToolPageView::query()
            ->where('page', $page)
            ->where('hour_bucket', 'like', $todayPrefix.'%')
            ->count();
        $hourViews = (int) ToolPageView::query()
            ->where('page', $page)
            ->where('hour_bucket', $hourBucket)
            ->count();
        $uniqueToday = (int) ToolPageView::query()
            ->where('page', $page)
            ->where('hour_bucket', 'like', $todayPrefix.'%')
            ->selectRaw('COUNT(DISTINCT ip_hash) as c')
            ->value('c');
        $uniqueHour = $hourViews;

        return [
            'total_views' => $totalViews,
            'today_views' => $todayViews,
            'hour_views' => $hourViews,
            'unique_today' => $uniqueToday,
            'unique_hour' => $uniqueHour,
        ];
    }
}
