<?php

namespace App\Services;

use App\Enums\MonitorStatus;
use App\Models\Monitor;

class MonitorStatusResolver
{
    public function resolve(Monitor $monitor, bool $isUp, int $consecutiveFailures): MonitorStatus
    {
        if ($isUp) {
            return MonitorStatus::Up;
        }

        if ($consecutiveFailures >= $monitor->threshold) {
            return MonitorStatus::Down;
        }

        return match ($monitor->status) {
            MonitorStatus::Down => MonitorStatus::Down,
            MonitorStatus::Up => MonitorStatus::Up,
            MonitorStatus::Pending => MonitorStatus::Pending,
        };
    }

    public function consecutiveFailuresAfterCheck(Monitor $monitor, bool $isUp): int
    {
        return $isUp ? 0 : $monitor->consecutive_failures + 1;
    }
}
