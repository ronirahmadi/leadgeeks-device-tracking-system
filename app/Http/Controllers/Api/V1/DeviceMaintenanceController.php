<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\MaintenanceStatus;
use App\Http\Resources\Api\DeviceMaintenanceResource;
use App\Models\Device;
use App\Models\DeviceMaintenance;
use App\Services\DeviceMaintenanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class DeviceMaintenanceController extends ApiController
{
    public function __construct(private readonly DeviceMaintenanceService $service) {}

    #[OA\Get(
        path: '/maintenance',
        operationId: 'listMaintenance',
        summary: 'List maintenance tickets',
        security: [['sanctum' => []]],
        tags: ['Maintenance'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'string', enum: ['pending', 'in_progress', 'completed', 'cancelled'])),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', example: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Tickets retrieved'),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', DeviceMaintenance::class);

        $tickets = $this->service->paginate(
            (int) $request->input('per_page', 15),
            $request->input('status'),
        );

        return $this->success(
            DeviceMaintenanceResource::collection($tickets),
            'Maintenance tickets retrieved',
            meta: ['pagination' => ['total' => $tickets->total()]],
        );
    }

    #[OA\Post(
        path: '/maintenance',
        operationId: 'createMaintenance',
        summary: 'Create a maintenance ticket',
        security: [['sanctum' => []]],
        tags: ['Maintenance'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreMaintenanceRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Ticket created'),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', DeviceMaintenance::class);

        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'issue_description' => 'required|string',
            'assigned_technician' => 'nullable|exists:users,id',
            'cost' => 'nullable|numeric|min:0',
            'repair_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $device = Device::query()->findOrFail($validated['device_id']);
        $ticket = $this->service->create($device, $validated, $request->user());

        return $this->created(new DeviceMaintenanceResource($ticket->load(['device', 'reporter'])), 'Ticket created');
    }

    #[OA\Patch(
        path: '/maintenance/{maintenance}/status',
        operationId: 'updateMaintenanceStatus',
        summary: 'Update maintenance ticket status',
        security: [['sanctum' => []]],
        tags: ['Maintenance'],
        parameters: [
            new OA\Parameter(name: 'maintenance', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateMaintenanceStatusRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Status updated'),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
        ],
    )]
    public function updateStatus(Request $request, DeviceMaintenance $maintenance): JsonResponse
    {
        $this->authorize('update', $maintenance);

        $validated = $request->validate([
            'maintenance_status' => ['required', Rule::enum(MaintenanceStatus::class)],
            'cost' => 'nullable|numeric|min:0',
            'completion_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $ticket = $this->service->updateStatus(
            $maintenance,
            MaintenanceStatus::from($validated['maintenance_status']),
            $request->user(),
            $validated,
        );

        return $this->success(new DeviceMaintenanceResource($ticket), 'Status updated');
    }
}
