<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceType',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Laptop'),
        new OA\Property(property: 'slug', type: 'string', example: 'laptop'),
        new OA\Property(property: 'description', type: 'string', example: 'Portable computers for mobile employees', nullable: true),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'DeviceStatus',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 2),
        new OA\Property(property: 'name', type: 'string', example: 'Assigned'),
        new OA\Property(property: 'slug', type: 'string', example: 'assigned'),
        new OA\Property(property: 'color', type: 'string', example: '#3b82f6'),
        new OA\Property(property: 'description', type: 'string', example: 'Currently assigned to an employee', nullable: true),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'sort_order', type: 'integer', example: 2),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'DeviceTypeListResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Device types retrieved successfully'),
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/DeviceType'),
        ),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
#[OA\Schema(
    schema: 'DeviceStatusListResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Device statuses retrieved successfully'),
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/DeviceStatus'),
        ),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
class LookupSchemas
{
}
