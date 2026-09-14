<?php

namespace App\Console\Commands;

use App\Services\FloodCrawlService;
use Illuminate\Console\Command;

class FloodCrawlCommand extends Command
{
    protected $signature = 'flood:crawl';

    protected $description = 'Crawl news feeds and sync stats, people, PM updates, and map areas for Flood Nepal';

    public function handle(FloodCrawlService $service): int
    {
        $this->info('Crawling flood sources…');
        foreach ($service->crawl() as $row) {
            $line = sprintf('[%s] %s — %s (%d items, %dms)', strtoupper($row['status']), $row['source'], $row['message'], $row['items'], $row['duration']);
            $row['status'] === 'ok' ? $this->line($line) : $this->error($line);
        }
        $this->info('Done.');

        return self::SUCCESS;
    }
}
