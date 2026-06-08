<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\DeviceAssignmentResource;
use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\User;
use App\Services\DeviceAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DeviceAssignmentController extends ApiController
{
    public function __construct(private readonly DeviceAssignmentService $service) {}

    #[OA\Get(
        path: '/assignments',
        operationId: 'listAssignments',
        summary: 'List device assignments',
        security: [['sanctum' => []]],
        tags: ['Assignments'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', example: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Assignments retrieved'),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', DeviceAssignment::class);

        $assignments = $this->service->paginate(
            (int) $request->input('per_page', 15),
            $request->string('search')->toString() ?: null,
        );

        return $this->success(
            DeviceAssignmentResource::collection($assignments),
            'Assignments retrieved successfully',
            meta: ['pagination' => [
                'current_page' => $assignments->currentPage(),
                'total' => $assignments->total(),
            ]],
        );
    }

    #[OA\Post(
        path: '/assignments',
        operationId: 'createAssignment',
        summary: 'Assign a device to an employee',
        security: [['sanctum' => []]],
        tags: ['Assignments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreAssignmentRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Device assigned'),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', DeviceAssignment::class);

        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'assigned_to' => 'required|exists:users,id',
            'assignment_notes' => 'nullable|string',
        ]);

        $device = Device::query()->findOrFail($validated['device_id']);
        $assignee = User::query()->findOrFail($validated['assigned_to']);

        $assignment = $this->service->assign(
            $device,
            $assignee,
            $request->user(),
            $validated['assignment_notes'] ?? null,
        );

        return $this->created(new DeviceAssignmentResource($assignment), 'Device assigned');
    }

    #[OA\Post(
        path: '/devices/{device}/return',
        operationId: 'returnDevice',
        summary: 'Return a device from its assignee',
        security: [['sanctum' => []]],
        tags: ['Assignments'],
        parameters: [
            new OA\Parameter(name: 'device', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: '#/components/schemas/ReturnDeviceRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Device returned'),
            new OA\Response(response: 404, description: 'No active assignment', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
        ],
    )]
    public function returnDevice(Request $request, Device $device): JsonResponse
    {
        $this->authorize('update', DeviceAssignment::class);

        $assignment = $this->service->returnDevice(
            $device,
            $request->user(),
            $request->input('notes'),
        );

        if ($assignment === null) {
            return $this->error('No active assignment found for this device.', 404);
        }

        return $this->success(new DeviceAssignmentResource($assignment), 'Device returned');
    }
}
