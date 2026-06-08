<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\DepartmentResource;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DepartmentController extends ApiController
{
    public function __construct(private readonly DepartmentService $service) {}

    #[OA\Get(
        path: '/departments',
        operationId: 'listDepartments',
        summary: 'List departments',
        security: [['sanctum' => []]],
        tags: ['Departments'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', example: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Departments retrieved'),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Department::class);

        $departments = $this->service->paginate(
            $request->string('search')->toString() ?: null,
            (int) $request->input('per_page', 15),
        );

        return $this->success(
            DepartmentResource::collection($departments),
            'Departments retrieved successfully',
            meta: ['pagination' => [
                'current_page' => $departments->currentPage(),
                'last_page' => $departments->lastPage(),
                'per_page' => $departments->perPage(),
                'total' => $departments->total(),
            ]],
        );
    }

    #[OA\Post(
        path: '/departments',
        operationId: 'createDepartment',
        summary: 'Create a department',
        security: [['sanctum' => []]],
        tags: ['Departments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreDepartmentRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Department created'),
            new OA\Response(response: 422, description: 'Validation failed', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Department::class);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
        ]);

        $department = $this->service->create($validated);

        return $this->created(new DepartmentResource($department->load('manager')), 'Department created');
    }

    #[OA\Get(
        path: '/departments/{department}',
        operationId: 'showDepartment',
        summary: 'Get department by ID',
        security: [['sanctum' => []]],
        tags: ['Departments'],
        parameters: [
            new OA\Parameter(name: 'department', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Department retrieved'),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
        ],
    )]
    public function show(Department $department): JsonResponse
    {
        $this->authorize('view', $department);

        return $this->success(new DepartmentResource($department->load(['manager'])->loadCount('employees')));
    }

    #[OA\Put(
        path: '/departments/{department}',
        operationId: 'updateDepartment',
        summary: 'Update a department',
        security: [['sanctum' => []]],
        tags: ['Departments'],
        parameters: [
            new OA\Parameter(name: 'department', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: '#/components/schemas/StoreDepartmentRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Department updated'),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundResponse')),
        ],
    )]
    public function update(Request $request, Department $department): JsonResponse
    {
        $this->authorize('update', $department);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:120',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
        ]);

        $department = $this->service->update($department, $validated);

        return $this->success(new DepartmentResource($department), 'Department updated');
    }
}
