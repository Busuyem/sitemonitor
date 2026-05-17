<?php

namespace App\Console\Commands;

use App\Interfaces\MonitorRepositoryInterface;
use App\Jobs\CheckMonitorJob;
use Illuminate\Console\Command;

class CheckDueMonitorsCommand extends Command
{
    protected $signature = 'monitors:check';

    protected $description = 'Dispatch uptime checks for monitors that are due';

    public function handle(MonitorRepositoryInterface $monitorRepository): int
    {
        $dueMonitors = $monitorRepository->dueForCheck();

        foreach ($dueMonitors as $monitor) {
            CheckMonitorJob::dispatch($monitor);
        }

        $this->info("Dispatched {$dueMonitors->count()} monitor check(s).");

        return self::SUCCESS;
    }
}
