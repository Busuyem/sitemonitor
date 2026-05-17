<?php

namespace App\Services;

use App\DTOs\CreateMonitorData;
use App\Exceptions\MonitorNotFoundException;
use App\Interfaces\MonitorCheckRepositoryInterface;
use App\Interfaces\MonitorRepositoryInterface;
use App\Models\Monitor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MonitorService
{
    public function __construct(
        private readonly MonitorRepositoryInterface $monitorRepository,
        private readonly MonitorCheckRepositoryInterface $monitorCheckRepository,
    ) {}

    public function create(CreateMonitorData $data): Monitor
    {
        return $this->monitorRepository->create($data->toRepositoryAttributes());
    }

    /**
     * @return Collection<int, Monitor>
     */
    public function list(): Collection
    {
        return $this->monitorRepository->all();
    }

    public function history(int $monitorId, int $page, int $perPage): LengthAwarePaginator
    {
        if (! $this->monitorRepository->exists($monitorId)) {
            throw new MonitorNotFoundException;
        }

        return $this->monitorCheckRepository->paginateForMonitor($monitorId, $perPage, $page);
    }
}
