<?php

namespace App\Services;

use App\Interfaces\MonitorCheckRepositoryInterface;

class UptimePercentageCalculator
{
    public function __construct(
        private readonly MonitorCheckRepositoryInterface $monitorCheckRepository,
    ) {}

    public function calculate(int $monitorId): ?float
    {
        return $this->monitorCheckRepository->uptimePercentageForMonitor($monitorId);
    }
}
