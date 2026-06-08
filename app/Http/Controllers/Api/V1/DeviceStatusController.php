<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\Lookup\IndexLookupRequest;
use App\Http\Resources\Api\DeviceStatusResource;
use App\Services\DeviceStatusService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DeviceStatusController extends ApiController
{
    public function __construct(
        private readonly DeviceStatusService $deviceStatusService,
    ) {}

    #[OA\Get(
        path: '/statuses',
        operationId: 'listDeviceStatuses',
        summary: 'List device statuses',
        description: 'Returns all active device statuses (Available, Assigned, In Repair, etc.).',
        security: [['sanctum' => []]],
        tags: ['Device Statuses'],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Enable pagination when provided', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15)),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Device statuses retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DeviceStatusListResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function index(IndexLookupRequest $request): JsonResponse
    {
        $perPage = $request->validated('per_page');
        $statuses = $this->deviceStatusService->list($perPage);

        return $this->success(
            DeviceStatusResource::collection($statuses),
            'Device statuses retrieved successfully',
        );
    }
}
