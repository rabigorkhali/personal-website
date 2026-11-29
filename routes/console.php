<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('flood:crawl')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/flood-crawl.log'));

Schedule::command('conversions:cleanup --minutes=10')
    ->everyMinute()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/conversions-cleanup.log'));

foreach (['07:00', '19:00'] as $time) {
    Schedule::command('ai-video:auto-daily')
        ->dailyAt($time)
        ->timezone('Asia/Kathmandu')
        ->withoutOverlapping()
        ->runInBackground()
        ->appendOutputTo(storage_path('logs/ai-video.log'));
}
