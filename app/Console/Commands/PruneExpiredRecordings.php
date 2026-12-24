<?php

namespace App\Console\Commands;

use App\Models\LiveSession;
use Illuminate\Console\Command;

class PruneExpiredRecordings extends Command
{
    protected $signature = 'recordings:prune {--days=15 : Delete class recordings older than this many days from LMS DB and Cloudflare R2}';

    protected $description = 'Automatically remove class recordings older than 15 days from live_sessions and Cloudflare R2';

    public function handle()
    {
        $days = max(1, (int) $this->option('days'));
        $pruned = LiveSession::pruneExpiredRecordings($days);
        $this->info("Pruned {$pruned} expired class recording(s) older than {$days} days.");
        return 0;
    }
}
