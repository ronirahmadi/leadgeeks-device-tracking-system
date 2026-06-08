<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\Lookup\IndexLookupRequest;
use App\Http\Resources\Api\DeviceTypeResource;
use App\Services\DeviceTypeService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DeviceTypeController extends ApiController
{
    public function __construct(
        private readonly DeviceTypeService $deviceTypeService,
    ) {}

    #[OA\Get(
        path: '/device-types',
        operationId: 'listDeviceTypes',
        summary: 'List device types',
        description: 'Returns all active device types (Laptop, Desktop, Monitor, etc.).',
        security: [['sanctum' => []]],
        tags: ['Device Types'],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Enable pagination when provided', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15)),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Device types retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DeviceTypeListResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function index(IndexLookupRequest $request): JsonResponse
    {
        $perPage = $request->validated('per_page');
        $deviceTypes = $this->deviceTypeService->list($perPage);

        return $this->success(
            DeviceTypeResource::collection($deviceTypes),
            'Device types retrieved successfully',
        );
    }
}
