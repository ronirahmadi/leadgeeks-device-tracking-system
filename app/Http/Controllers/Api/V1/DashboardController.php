<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\DashboardResource;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use OpenApi\Attributes as OA;

class DashboardController extends ApiController
{
    public function __construct(
        private readonly DashboardService $dashboardService,
    ) {}

    #[OA\Get(
        path: '/dashboard',
        operationId: 'getDashboard',
        summary: 'Get dashboard summary',
        description: 'Returns dashboard metrics. Admins receive full breakdowns by status and type; employees receive their assigned device summary.',
        security: [['sanctum' => []]],
        tags: ['Dashboard'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dashboard summary retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/DashboardResponse'),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/UnauthorizedResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/ForbiddenResponse')),
        ],
    )]
    public function index(): JsonResponse
    {
        Gate::authorize('viewDashboard');

        $summary = $this->dashboardService->getSummary(auth()->user());

        return $this->success(
            new DashboardResource($summary),
            'Dashboard summary retrieved successfully',
        );
    }
}
