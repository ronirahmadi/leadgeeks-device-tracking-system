<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreDeviceRequest',
    required: ['asset_code', 'serial_number', 'device_name', 'device_type_id', 'status_id'],
    properties: [
        new OA\Property(property: 'asset_code', type: 'string', maxLength: 50, example: 'AST-LAP-010'),
        new OA\Property(property: 'serial_number', type: 'string', maxLength: 100, example: 'SN-DELL-XPS-99999'),
        new OA\Property(property: 'device_name', type: 'string', maxLength: 150, example: 'Dell XPS 15'),
        new OA\Property(property: 'device_type_id', type: 'integer', example: 1),
        new OA\Property(property: 'assigned_user_id', type: 'integer', example: 1, nullable: true),
        new OA\Property(property: 'status_id', type: 'integer', example: 1),
        new OA\Property(property: 'purchase_date', type: 'string', format: 'date', example: '2024-01-15', nullable: true),
        new OA\Property(property: 'warranty_expiry', type: 'string', format: 'date', example: '2027-01-15', nullable: true),
        new OA\Property(property: 'last_checked_date', type: 'string', format: 'date', example: '2026-05-01', nullable: true),
        new OA\Property(property: 'location', type: 'string', maxLength: 150, example: 'HQ - Floor 3, Desk 12', nullable: true),
        new OA\Property(property: 'notes', type: 'string', example: 'Primary laptop for IT Manager', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'UpdateDeviceRequest',
    properties: [
        new OA\Property(property: 'asset_code', type: 'string', maxLength: 50, example: 'AST-LAP-010'),
        new OA\Property(property: 'serial_number', type: 'string', maxLength: 100, example: 'SN-DELL-XPS-99999'),
        new OA\Property(property: 'device_name', type: 'string', maxLength: 150, example: 'Dell XPS 15'),
        new OA\Property(property: 'device_type_id', type: 'integer', example: 1),
        new OA\Property(property: 'assigned_user_id', type: 'integer', example: 2, nullable: true),
        new OA\Property(property: 'status_id', type: 'integer', example: 2),
        new OA\Property(property: 'purchase_date', type: 'string', format: 'date', example: '2024-01-15', nullable: true),
        new OA\Property(property: 'warranty_expiry', type: 'string', format: 'date', example: '2027-01-15', nullable: true),
        new OA\Property(property: 'last_checked_date', type: 'string', format: 'date', example: '2026-06-01', nullable: true),
        new OA\Property(property: 'location', type: 'string', maxLength: 150, example: 'HQ - Finance Dept', nullable: true),
        new OA\Property(property: 'notes', type: 'string', example: 'Reassigned to finance team', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'Device',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'asset_code', type: 'string', example: 'AST-LAP-001'),
        new OA\Property(property: 'serial_number', type: 'string', example: 'SN-DELL-XPS-78421'),
        new OA\Property(property: 'device_name', type: 'string', example: 'Dell XPS 15'),
        new OA\Property(property: 'display_label', type: 'string', example: 'AST-LAP-001 — Dell XPS 15'),
        new OA\Property(property: 'device_type_id', type: 'integer', example: 1),
        new OA\Property(property: 'assigned_user_id', type: 'integer', example: 1, nullable: true),
        new OA\Property(property: 'status_id', type: 'integer', example: 2),
        new OA\Property(property: 'purchase_date', type: 'string', format: 'date', example: '2024-01-15', nullable: true),
        new OA\Property(property: 'warranty_expiry', type: 'string', format: 'date', example: '2027-01-15', nullable: true),
        new OA\Property(property: 'last_checked_date', type: 'string', format: 'date', example: '2026-05-01', nullable: true),
        new OA\Property(property: 'location', type: 'string', example: 'HQ - Floor 3, Desk 12', nullable: true),
        new OA\Property(property: 'notes', type: 'string', nullable: true),
        new OA\Property(property: 'is_assigned', type: 'boolean', example: true),
        new OA\Property(property: 'is_warranty_expired', type: 'boolean', example: false),
        new OA\Property(property: 'is_warranty_expiring_soon', type: 'boolean', example: false),
        new OA\Property(property: 'warranty_days_remaining', type: 'integer', example: 616, nullable: true),
        new OA\Property(property: 'device_type', ref: '#/components/schemas/DeviceType', nullable: true),
        new OA\Property(property: 'status', ref: '#/components/schemas/DeviceStatus', nullable: true),
        new OA\Property(property: 'assigned_user', ref: '#/components/schemas/User', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'DeviceListResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Devices retrieved successfully'),
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Device'),
        ),
        new OA\Property(
            property: 'meta',
            properties: [
                new OA\Property(property: 'pagination', ref: '#/components/schemas/PaginationMeta'),
            ],
            type: 'object',
        ),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
#[OA\Schema(
    schema: 'DeviceResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Device retrieved successfully'),
        new OA\Property(property: 'data', ref: '#/components/schemas/Device'),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
#[OA\Schema(
    schema: 'DeviceDeleteResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Device deleted successfully'),
        new OA\Property(property: 'data', nullable: true, example: null),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
class DeviceSchemas
{
}
