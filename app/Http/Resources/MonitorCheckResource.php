<?php

namespace App\Http\Resources;

use App\Support\FormatsApiTimestamps;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\MonitorCheck */
class MonitorCheckResource extends JsonResource
{
    use FormatsApiTimestamps;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'monitor_id' => $this->monitor_id,
            'status_code' => $this->status_code,
            'response_time_ms' => $this->response_time_ms,
            'is_up' => $this->is_up,
            'checked_at' => $this->formatApiTimestamp($this->checked_at),
        ];
    }
}
