<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class HealthController extends ApiController
{
    #[OA\Get(
        path: '/health',
        operationId: 'healthCheck',
        summary: 'API health check',
        description: 'Public endpoint to verify the API is running.',
        tags: ['System'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'API is healthy',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'API is healthy'),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'status', type: 'string', example: 'ok'),
                                new OA\Property(property: 'version', type: 'string', example: 'v1'),
                                new OA\Property(property: 'timestamp', type: 'string', format: 'date-time', example: '2026-06-08T12:00:00+00:00'),
                            ],
                            type: 'object',
                        ),
                        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
                        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
                    ],
                ),
            ),
        ],
    )]
    public function __invoke(): JsonResponse
    {
        return $this->success([
            'status' => 'ok',
            'version' => 'v1',
            'timestamp' => now()->toIso8601String(),
        ], 'API is healthy');
    }
}
