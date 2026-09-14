<?php

namespace App\Console\Commands;

use App\Services\FileConverterService;
use Illuminate\Console\Command;

class CleanupConversionsCommand extends Command
{
    protected $signature = 'conversions:cleanup {--minutes=10 : Delete conversion files older than this many minutes}';

    protected $description = 'Auto-delete file converter uploads/outputs older than N minutes';

    public function handle(FileConverterService $converter): int
    {
        $minutes = max(1, (int) $this->option('minutes'));
        $result = $converter->cleanupOlderThan($minutes);

        $this->info("Deleted {$result['deleted']} item(s); kept {$result['kept']} recent item(s) (older than {$minutes} min).");

        return self::SUCCESS;
    }
}
