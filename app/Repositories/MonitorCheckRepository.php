<?php

namespace App\Repositories;

use App\Interfaces\MonitorCheckRepositoryInterface;
use App\Models\MonitorCheck;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MonitorCheckRepository implements MonitorCheckRepositoryInterface
{
    public function create(array $data): MonitorCheck
    {
        return MonitorCheck::query()->create($data);
    }

    public function paginateForMonitor(int $monitorId, int $perPage, int $page): LengthAwarePaginator
    {
        return MonitorCheck::query()
            ->where('monitor_id', $monitorId)
            ->orderByDesc('checked_at')
            ->paginate(perPage: $perPage, page: $page);
    }

    public function uptimePercentageForMonitor(int $monitorId): ?float
    {
        $total = MonitorCheck::query()->where('monitor_id', $monitorId)->count();

        if ($total === 0) {
            return null;
        }

        $upCount = MonitorCheck::query()
            ->where('monitor_id', $monitorId)
            ->where('is_up', true)
            ->count();

        return round(($upCount / $total) * 100, 1);
    }
}
