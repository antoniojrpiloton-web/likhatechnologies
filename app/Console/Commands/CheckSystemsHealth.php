<?php

namespace App\Console\Commands;

use App\Services\HealthCheckService;
use Illuminate\Console\Command;

class CheckSystemsHealth extends Command
{
    protected $signature = 'monitor:check-all';

    protected $description = 'Run uptime, latency, SSL, and overdue cron checks across all monitored AnMari Technologies systems.';

    public function handle(HealthCheckService $service): int
    {
        $count = $service->checkAll();
        $overdue = $service->checkStaleCrons();
        $this->info("Checked {$count} system(s); {$overdue} overdue cron job(s).");

        return self::SUCCESS;
    }
}
