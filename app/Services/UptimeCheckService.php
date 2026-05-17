<?php

namespace App\Services;

use App\DTOs\UrlCheckResult;
use App\Enums\MonitorStatus;
use App\Interfaces\MonitorCheckRepositoryInterface;
use App\Interfaces\MonitorRepositoryInterface;
use App\Interfaces\NotificationServiceInterface;
use App\Interfaces\UrlCheckerInterface;
use App\Models\Monitor;

class UptimeCheckService
{
    public function __construct(
        private readonly MonitorRepositoryInterface $monitorRepository,
        private readonly MonitorCheckRepositoryInterface $monitorCheckRepository,
        private readonly UrlCheckerInterface $urlChecker,
        private readonly MonitorStatusResolver $statusResolver,
        private readonly UptimePercentageCalculator $uptimeCalculator,
        private readonly NotificationServiceInterface $notificationService,
    ) {}

    public function check(Monitor $monitor): void
    {
        $result = $this->urlChecker->check($monitor->url);
        $checkedAt = now();
        $previousStatus = $monitor->status;

        $this->recordCheck($monitor, $result, $checkedAt);

        $consecutiveFailures = $this->statusResolver->consecutiveFailuresAfterCheck($monitor, $result->isUp);
        $newStatus = $this->statusResolver->resolve($monitor, $result->isUp, $consecutiveFailures);

        $updatedMonitor = $this->monitorRepository->update($monitor, [
            'status' => $newStatus->value,
            'consecutive_failures' => $consecutiveFailures,
            'last_checked_at' => $checkedAt,
            'uptime_percentage' => $this->uptimeCalculator->calculate($monitor->id),
        ]);

        $this->dispatchStatusNotifications($previousStatus, $newStatus, $updatedMonitor);
    }

    private function recordCheck(Monitor $monitor, UrlCheckResult $result, \DateTimeInterface $checkedAt): void
    {
        $this->monitorCheckRepository->create([
            'monitor_id' => $monitor->id,
            'status_code' => $result->statusCode,
            'response_time_ms' => $result->responseTimeMs,
            'is_up' => $result->isUp,
            'checked_at' => $checkedAt,
        ]);
    }

    private function dispatchStatusNotifications(
        MonitorStatus $previousStatus,
        MonitorStatus $newStatus,
        Monitor $monitor,
    ): void {
        if ($previousStatus !== MonitorStatus::Down && $newStatus === MonitorStatus::Down) {
            $this->notificationService->notifyDown($monitor);
        }

        if ($previousStatus === MonitorStatus::Down && $newStatus === MonitorStatus::Up) {
            $this->notificationService->notifyUp($monitor);
        }
    }
}
