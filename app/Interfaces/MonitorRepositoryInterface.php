<?php

namespace App\Interfaces;

use App\Models\Monitor;
use Illuminate\Support\Collection;

interface MonitorRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Monitor;

    /**
     * @return Collection<int, Monitor>
     */
    public function all(): Collection;

    public function find(int $id): ?Monitor;

    public function exists(int $id): bool;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Monitor $monitor, array $data): Monitor;

    /**
     * @return Collection<int, Monitor>
     */
    public function dueForCheck(): Collection;
}
