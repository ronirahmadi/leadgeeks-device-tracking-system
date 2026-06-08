<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreAssignmentRequest',
    required: ['device_id', 'assigned_to'],
    properties: [
        new OA\Property(property: 'device_id', type: 'integer', example: 1),
        new OA\Property(property: 'assigned_to', type: 'integer', example: 2),
        new OA\Property(property: 'assignment_notes', type: 'string', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'ReturnDeviceRequest',
    properties: [
        new OA\Property(property: 'notes', type: 'string', nullable: true, example: 'Employee offboarding'),
    ],
)]
#[OA\Schema(
    schema: 'Assignment',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'device_id', type: 'integer', example: 1),
        new OA\Property(property: 'assigned_to', type: 'integer', example: 2),
        new OA\Property(property: 'status', type: 'string', example: 'assigned'),
        new OA\Property(property: 'assigned_date', type: 'string', format: 'date', example: '2026-06-01'),
    ],
)]
#[OA\Schema(
    schema: 'StoreMaintenanceRequest',
    required: ['device_id', 'issue_description'],
    properties: [
        new OA\Property(property: 'device_id', type: 'integer', example: 1),
        new OA\Property(property: 'issue_description', type: 'string', example: 'Screen flickering'),
        new OA\Property(property: 'assigned_technician', type: 'integer', nullable: true),
        new OA\Property(property: 'cost', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'repair_date', type: 'string', format: 'date', nullable: true),
        new OA\Property(property: 'notes', type: 'string', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'UpdateMaintenanceStatusRequest',
    required: ['maintenance_status'],
    properties: [
        new OA\Property(property: 'maintenance_status', type: 'string', enum: ['pending', 'in_progress', 'completed', 'cancelled']),
        new OA\Property(property: 'cost', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'completion_date', type: 'string', format: 'date', nullable: true),
        new OA\Property(property: 'notes', type: 'string', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'MaintenanceTicket',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'device_id', type: 'integer', example: 1),
        new OA\Property(property: 'issue_description', type: 'string'),
        new OA\Property(property: 'maintenance_status', type: 'string', example: 'pending'),
    ],
)]
#[OA\Schema(
    schema: 'StoreDepartmentRequest',
    required: ['name'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Engineering'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'manager_id', type: 'integer', nullable: true),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
    ],
)]
#[OA\Schema(
    schema: 'Department',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Engineering'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
    ],
)]
class AssetManagementSchemas
{
}
