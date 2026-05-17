<?php

namespace App\Repositories;

use App\Interfaces\MonitorRepositoryInterface;
use App\Models\Monitor;
use Illuminate\Support\Collection;

class MonitorRepository implements MonitorRepositoryInterface
{
    public function create(array $data): Monitor
    {
        return Monitor::query()->create($data);
    }

    public function all(): Collection
    {
        return Monitor::query()->orderBy('id')->get();
    }

    public function find(int $id): ?Monitor
    {
        return Monitor::query()->find($id);
    }

    public function exists(int $id): bool
    {
        return Monitor::query()->whereKey($id)->exists();
    }

    public function update(Monitor $monitor, array $data): Monitor
    {
        $monitor->update($data);

        return $monitor->fresh();
    }

    public function dueForCheck(): Collection
    {
        return Monitor::query()
            ->dueForCheck()
            ->orderBy('id')
            ->get();
    }
}
