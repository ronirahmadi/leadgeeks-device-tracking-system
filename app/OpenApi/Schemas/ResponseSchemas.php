<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PaginationMeta',
    properties: [
        new OA\Property(property: 'current_page', type: 'integer', example: 1),
        new OA\Property(property: 'per_page', type: 'integer', example: 15),
        new OA\Property(property: 'total', type: 'integer', example: 11),
        new OA\Property(property: 'last_page', type: 'integer', example: 1),
        new OA\Property(property: 'from', type: 'integer', example: 1, nullable: true),
        new OA\Property(property: 'to', type: 'integer', example: 11, nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'ApiMeta',
    properties: [
        new OA\Property(property: 'pagination', ref: '#/components/schemas/PaginationMeta', nullable: true),
    ],
    type: 'object',
)]
#[OA\Schema(
    schema: 'ApiSuccessResponse',
    required: ['success', 'message', 'data', 'meta', 'errors'],
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Success'),
        new OA\Property(property: 'data', nullable: true),
        new OA\Property(property: 'meta', ref: '#/components/schemas/ApiMeta'),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
#[OA\Schema(
    schema: 'ApiErrorResponse',
    required: ['success', 'message', 'data', 'meta', 'errors'],
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string', example: 'An error occurred'),
        new OA\Property(property: 'data', nullable: true),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
#[OA\Schema(
    schema: 'ValidationErrorResponse',
    required: ['success', 'message', 'data', 'meta', 'errors'],
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string', example: 'Validation failed'),
        new OA\Property(property: 'data', nullable: true, example: null),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(
            property: 'errors',
            type: 'object',
            example: ['email' => ['The email field is required.']],
        ),
    ],
)]
#[OA\Schema(
    schema: 'UnauthorizedResponse',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/ApiErrorResponse'),
    ],
    example: [
        'success' => false,
        'message' => 'Unauthenticated.',
        'data' => null,
        'meta' => new \stdClass,
        'errors' => new \stdClass,
    ],
)]
#[OA\Schema(
    schema: 'ForbiddenResponse',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/ApiErrorResponse'),
    ],
    example: [
        'success' => false,
        'message' => 'This action is unauthorized.',
        'data' => null,
        'meta' => new \stdClass,
        'errors' => new \stdClass,
    ],
)]
#[OA\Schema(
    schema: 'NotFoundResponse',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/ApiErrorResponse'),
    ],
    example: [
        'success' => false,
        'message' => 'Resource not found',
        'data' => null,
        'meta' => new \stdClass,
        'errors' => new \stdClass,
    ],
)]
class ResponseSchemas
{
}
