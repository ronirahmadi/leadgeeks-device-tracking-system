<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginRequest',
    required: ['email', 'password'],
    properties: [
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@leadgeeks.com'),
        new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password'),
        new OA\Property(property: 'device_name', type: 'string', example: 'postman', description: 'Token label for the client device'),
    ],
)]
#[OA\Schema(
    schema: 'User',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'employee_id', type: 'string', example: 'EMP-1001', nullable: true),
        new OA\Property(property: 'name', type: 'string', example: 'Admin User'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@leadgeeks.com'),
        new OA\Property(property: 'role', type: 'string', enum: ['admin', 'employee'], example: 'admin'),
        new OA\Property(property: 'role_label', type: 'string', example: 'Administrator'),
        new OA\Property(property: 'department', type: 'string', example: 'IT', nullable: true),
        new OA\Property(property: 'position', type: 'string', example: 'IT Manager', nullable: true),
        new OA\Property(property: 'phone', type: 'string', example: '+62-812-1001-0001', nullable: true),
        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'LoginResponseData',
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
        new OA\Property(property: 'token', type: 'string', example: '1|abcdefghijklmnopqrstuvwxyz'),
        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
    ],
)]
#[OA\Schema(
    schema: 'LoginSuccessResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Login successful'),
        new OA\Property(property: 'data', ref: '#/components/schemas/LoginResponseData'),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
#[OA\Schema(
    schema: 'MeSuccessResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Authenticated user'),
        new OA\Property(property: 'data', ref: '#/components/schemas/User'),
        new OA\Property(property: 'meta', type: 'object', example: new \stdClass),
        new OA\Property(property: 'errors', type: 'object', example: new \stdClass),
    ],
)]
class AuthSchemas
{
}
