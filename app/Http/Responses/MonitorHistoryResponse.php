<?php

namespace App\Http\Responses;

use App\Http\Resources\MonitorCheckResource;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

final class MonitorHistoryResponse
{
    public static function fromPaginator(LengthAwarePaginator $history): JsonResponse
    {
        return response()->json([
            'data' => MonitorCheckResource::collection($history->items()),
            'meta' => [
                'current_page' => $history->currentPage(),
                'per_page' => $history->perPage(),
                'total' => $history->total(),
            ],
        ]);
    }
}
