<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\DeviceFilterDTO;
use App\Http\Requests\Api\V1\Device\ExportDeviceRequest;
use App\Models\Device;
use App\Services\DeviceExportService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DeviceExportController extends ApiController
{
    public function __construct(
        private readonly DeviceExportService $exportService,
    ) {}

    #[OA\Get(
        path: '/devices/export',
        operationId: 'exportDevices',
        summary: 'Export devices to CSV',
        description: 'Downloads a CSV file of devices matching the provided filters. Respects role-based access (employees export only assigned devices).',
        security: [['sanctum' => []]],
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'device_type_id', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'status_id', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'assigned_user_id', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'assigned', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'active', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'in_repair', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'warranty_expiring', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'warranty_expired', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'sort_by', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'sort_direction', in: 'query', schema: new OA\Schema(type: 'string', enum: ['asc', 'desc'])),
        ],
        responses: [
            new OA\Response(response: 200, description: 'CSV file download'),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function __invoke(ExportDeviceRequest $request): BinaryFileResponse|JsonResponse
    {
        $this->authorize('export', Device::class);

        $filters = DeviceFilterDTO::fromArray($request->validated());
        $user = $request->user();

        if ($this->exportService->count($filters, $user) === 0) {
            return ApiResponse::error('No devices match the current filters to export.', 422);
        }

        return $this->exportService->download($filters, $user);
    }
}
