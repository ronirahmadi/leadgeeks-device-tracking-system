<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Device Tracking System API',
    description: <<<'DESC'
Company Device Tracking System REST API v1.

## Authentication
Obtain a bearer token via `POST /auth/login`, then include it in subsequent requests:

```
Authorization: Bearer {your-token}
```

## Roles
- **admin** — Full access to all devices and management operations
- **employee** — View assigned devices and related dashboard data only

## Response Envelope
All responses follow a consistent JSON structure with `success`, `message`, `data`, `meta`, and `errors` fields.
DESC,
    contact: new OA\Contact(name: 'Lead Geeks', email: 'admin@leadgeeks.com'),
)]
#[OA\Server(url: '/api/v1', description: 'API v1 Base URL')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum Token',
    description: 'Enter the token obtained from POST /auth/login',
)]
#[OA\Tag(name: 'Authentication', description: 'Login, logout, and user profile')]
#[OA\Tag(name: 'Dashboard', description: 'Dashboard summary and metrics')]
#[OA\Tag(name: 'Devices', description: 'Device asset management')]
#[OA\Tag(name: 'Device Types', description: 'Device type lookup data')]
#[OA\Tag(name: 'Device Statuses', description: 'Device status lookup data')]
#[OA\Tag(name: 'System', description: 'Health and system endpoints')]
#[OA\Tag(name: 'Assignments', description: 'Device assignment management')]
#[OA\Tag(name: 'Maintenance', description: 'Device maintenance tickets')]
#[OA\Tag(name: 'Departments', description: 'Department management')]
class OpenApiDocumentation
{
}
