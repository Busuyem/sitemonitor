<?php

namespace App\Jobs;

use App\Models\Monitor;
use App\Services\UptimeCheckService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckMonitorJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Monitor $monitor,
    ) {}

    public function handle(UptimeCheckService $uptimeCheckService): void
    {
        $this->monitor->refresh();

        if (! $this->monitor->isDueForCheck()) {
            return;
        }

        $uptimeCheckService->check($this->monitor);
    }
}
