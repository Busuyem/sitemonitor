<?php

namespace App\Http\Controllers\Api;

use App\DTOs\CreateMonitorData;
use App\Exceptions\MonitorNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\MonitorHistoryRequest;
use App\Http\Requests\StoreMonitorRequest;
use App\Http\Responses\MonitorHistoryResponse;
use App\Http\Resources\MonitorResource;
use App\Services\MonitorService;
use Illuminate\Http\JsonResponse;

class MonitorController extends Controller
{
    public function __construct(
        private readonly MonitorService $monitorService,
    ) {}

    public function store(StoreMonitorRequest $request): JsonResponse
    {
        $monitor = $this->monitorService->create(
            CreateMonitorData::fromValidated($request->validated()),
        );

        return (new MonitorResource($monitor))
            ->response()
            ->setStatusCode(201);
    }

    public function index(): JsonResponse
    {
        return MonitorResource::collection($this->monitorService->list())
            ->response();
    }

    public function history(int $id, MonitorHistoryRequest $request): JsonResponse
    {
        try {
            $history = $this->monitorService->history(
                $id,
                $request->page(),
                $request->perPage(),
            );
        } catch (MonitorNotFoundException) {
            return response()->json([
                'message' => 'Monitor not found.',
            ], 404);
        }

        return MonitorHistoryResponse::fromPaginator($history);
    }
}
