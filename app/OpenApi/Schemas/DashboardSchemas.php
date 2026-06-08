<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DashboardStatusCount',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 2),
        new OA\Property(property: 'name', type: 'string', example: 'Assigned'),
        new OA\Property(property: 'slug', type: 'string', example: 'assigned'),
        new OA\Property(property: 'count', type: 'integer', example: 6),
    ],
)]
#[OA\Schema(
    schema: 'DashboardTypeCount',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Laptop'),
        new OA\Property(property: 'slug', type: 'string', example: 'laptop'),
        new OA\Property(property: 'count', type: 'integer', example: 4),
    ],
)]
#[OA\Schema(
    schema: 'DashboardRecentDevice',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'asset_code', type: 'string', example: 'AST-LAP-001'),
        new OA\Property(property: 'device_name', type: 'string', example: 'Dell XPS 15'),
        new OA\Property(property: 'status', type: 'string', example: 'Assigned'),
        new OA\Property(property: 'device_type', type: 'string', example: 'Laptop'),
    ],
)]
#[OA\Schema(
    schema: 'DashboardData',
    properties: [
        new OA\Property(property: 'total_devices', type: 'integer', example: 11),
        new OA\Property(property: 'assigned_devices', type: 'integer', example: 6),
        new OA\Property(property: 'unassigned_devices', type: 'integer', example: 5),
        new OA\Property(property: 'in_repair_devices', type: 'integer', example: 1),
        new OA\Property(property: 'warranty_expiring_devices', type: 'integer', example: 0),
        new OA\Property(property: 'warranty_expired_devices', type: 'integer', example: 4),
        new OA\Property(property: 'role', type: 'string', enum: ['admin', 'employee'], example: 'admin'),
        new OA\Property(
            property: 'devices_by_status',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/DashboardStatusCount'),
            nullable: true,
        ),
        new OA\Property(
            property: 'devices_by_type',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/DashboardTypeCount'),
            nullable: true,
        ),
        new OA\Property(
            property: 'recent_devices',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/DashboardRecentDevice'),
            nullable: true,
        ),
    ],
)]
#[OA\Schema(
    schema: 'DashboardResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Dashboard summary retrieved successfully'),
        new OA\Property(property: 'data', ref: '#/components/schemas/DashboardData'),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
class DashboardSchemas
{
}
