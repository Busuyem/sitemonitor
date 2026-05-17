<?php

namespace App\Http\Resources;

use App\Enums\MonitorStatus;
use App\Support\FormatsApiTimestamps;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Monitor */
class MonitorResource extends JsonResource
{
    use FormatsApiTimestamps;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url,
            'check_interval' => $this->check_interval,
            'threshold' => $this->threshold,
            'status' => $this->status instanceof MonitorStatus ? $this->status->value : $this->status,
            'last_checked_at' => $this->formatApiTimestamp($this->last_checked_at),
            'uptime_percentage' => $this->uptime_percentage,
            'created_at' => $this->formatApiTimestamp($this->created_at),
        ];
    }
}
