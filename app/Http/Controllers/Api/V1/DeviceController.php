<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\DeviceFilterDTO;
use App\Http\Requests\Api\V1\Device\IndexDeviceRequest;
use App\Http\Requests\Api\V1\Device\StoreDeviceRequest;
use App\Http\Requests\Api\V1\Device\UpdateDeviceRequest;
use App\Http\Resources\Api\DeviceResource;
use App\Models\Device;
use App\Services\DeviceService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class DeviceController extends ApiController
{
    public function __construct(
        private readonly DeviceService $deviceService,
    ) {}

    #[OA\Get(
        path: '/devices',
        operationId: 'listDevices',
        summary: 'List devices',
        description: 'Returns a paginated list of devices. Admins see all devices; employees see only their assigned devices.',
        security: [['sanctum' => []]],
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', description: 'Search asset_code, serial_number, device_name, location', schema: new OA\Schema(type: 'string', example: 'Dell')),
            new OA\Parameter(name: 'device_type_id', in: 'query', schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'status_id', in: 'query', schema: new OA\Schema(type: 'integer', example: 2)),
            new OA\Parameter(name: 'assigned_user_id', in: 'query', schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'assigned', in: 'query', schema: new OA\Schema(type: 'boolean', example: true)),
            new OA\Parameter(name: 'active', in: 'query', description: 'Exclude retired/lost devices', schema: new OA\Schema(type: 'boolean', example: true)),
            new OA\Parameter(name: 'in_repair', in: 'query', schema: new OA\Schema(type: 'boolean', example: false)),
            new OA\Parameter(name: 'warranty_expiring', in: 'query', schema: new OA\Schema(type: 'boolean', example: false)),
            new OA\Parameter(name: 'warranty_expired', in: 'query', schema: new OA\Schema(type: 'boolean', example: false)),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15)),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Devices retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DeviceListResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function index(IndexDeviceRequest $request): JsonResponse
    {
        $this->authorize('viewAny', Device::class);

        $filters = DeviceFilterDTO::fromArray($request->validated());
        $devices = $this->deviceService->list($filters, $request->user());

        return $this->success(
            DeviceResource::collection($devices),
            'Devices retrieved successfully',
        );
    }

    #[OA\Get(
        path: '/devices/{device}',
        operationId: 'showDevice',
        summary: 'Get device by ID',
        description: 'Returns a single device. Employees can only view devices assigned to them.',
        security: [['sanctum' => []]],
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'device', in: 'path', required: true, description: 'Device ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Device retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DeviceResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
            new OA\Response(response: 404, description: 'Device not found', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
        ],
    )]
    public function show(Device $device): JsonResponse
    {
        $this->authorize('view', $device);

        $device->load(['deviceType', 'status', 'assignedUser']);

        return $this->success(
            new DeviceResource($device),
            'Device retrieved successfully',
        );
    }

    #[OA\Post(
        path: '/devices',
        operationId: 'createDevice',
        summary: 'Create a new device',
        description: 'Registers a new device in the asset inventory. **Admin only.**',
        security: [['sanctum' => []]],
        tags: ['Devices'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreDeviceRequest'),
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Device created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DeviceResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 403, description: 'Forbidden — Admin only', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function store(StoreDeviceRequest $request): JsonResponse
    {
        $this->authorize('create', Device::class);

        $device = $this->deviceService->create(
            $request->validated(),
            $request->user(),
        );

        return $this->created(
            new DeviceResource($device),
            'Device created successfully',
        );
    }

    #[OA\Put(
        path: '/devices/{device}',
        operationId: 'updateDevice',
        summary: 'Update a device',
        description: 'Updates an existing device. **Admin only.**',
        security: [['sanctum' => []]],
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'device', in: 'path', required: true, description: 'Device ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateDeviceRequest'),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Device updated successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DeviceResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 403, description: 'Forbidden — Admin only', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
            new OA\Response(response: 404, description: 'Device not found', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function update(UpdateDeviceRequest $request, Device $device): JsonResponse
    {
        $this->authorize('update', $device);

        $device = $this->deviceService->update(
            $device,
            $request->validated(),
            $request->user(),
        );

        return $this->success(
            new DeviceResource($device),
            'Device updated successfully',
        );
    }

    #[OA\Delete(
        path: '/devices/{device}',
        operationId: 'deleteDevice',
        summary: 'Delete a device',
        description: 'Soft-deletes a device from the inventory. **Admin only.**',
        security: [['sanctum' => []]],
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'device', in: 'path', required: true, description: 'Device ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Device deleted successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DeviceDeleteResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 403, description: 'Forbidden — Admin only', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
            new OA\Response(response: 404, description: 'Device not found', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
        ],
    )]
    public function destroy(Device $device): JsonResponse
    {
        $this->authorize('delete', $device);

        $this->deviceService->delete($device, request()->user());

        return ApiResponse::success(null, 'Device deleted successfully', Response::HTTP_OK);
    }

    #[OA\Post(
        path: '/devices/{device}/restore',
        operationId: 'restoreDevice',
        summary: 'Restore a soft-deleted device',
        security: [['sanctum' => []]],
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'device', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Device restored', content: new OA\JsonContent(ref: '#/components/schemas/DeviceResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
        ],
    )]
    public function restore(int $device): JsonResponse
    {
        $model = Device::withTrashed()->findOrFail($device);
        $this->authorize('restore', $model);

        $restored = $this->deviceService->restore($device, request()->user());

        return $this->success(new DeviceResource($restored), 'Device restored successfully');
    }
}
