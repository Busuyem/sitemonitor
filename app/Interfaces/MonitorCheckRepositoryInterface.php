<?php

namespace App\Interfaces;

use App\Models\MonitorCheck;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MonitorCheckRepositoryInterface
{
    public function create(array $data): MonitorCheck;

    public function paginateForMonitor(int $monitorId, int $perPage, int $page): LengthAwarePaginator;

    public function uptimePercentageForMonitor(int $monitorId): ?float;
}
