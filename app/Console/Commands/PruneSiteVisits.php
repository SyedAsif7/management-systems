<?php

namespace App\Console\Commands;

use App\Models\SiteVisit;
use Illuminate\Console\Command;

class PruneSiteVisits extends Command
{
    protected $signature = 'traffic:prune {--days=180 : Delete raw traffic rows older than this many days}';

    protected $description = 'Prune old site_visits analytics rows to keep the database compact and fast';

    public function handle()
    {
        $days = max(1, (int) $this->option('days'));
        $deleted = SiteVisit::pruneOlderThan($days);
        $this->info("Pruned {$deleted} site_visits row(s) older than {$days} days.");
        return 0;
    }
}
