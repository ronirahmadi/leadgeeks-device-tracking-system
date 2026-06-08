# Device Tracking System — Architecture

Foundation documentation for the Company Device Tracking System built on **Laravel 11**, **PHP 8.3+**, **MySQL**, **Livewire 3**, **Laravel Sanctum**, **L5 Swagger**, **Tailwind CSS**, and **Blade**.

---

## Installation Commands

### Prerequisites

- PHP 8.3+
- Composer 2.x
- Node.js 18+ & npm
- MySQL 8.x

### 1. Clone & install dependencies

```bash
composer create-project laravel/laravel:^11.0 device-tracking-system
cd device-tracking-system

# Pin patched framework & PHP 8.3 (see composer.json)
composer require laravel/framework:^11.44.1 --no-interaction

composer require laravel/sanctum livewire/livewire darkaonline/l5-swagger --no-interaction
composer require laravel/breeze --dev --no-interaction

php artisan breeze:install livewire --no-interaction
npm install && npm run build
```

### 2. Publish vendor assets

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Configure MySQL in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=device_tracking
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Database & documentation

```bash
php artisan migrate
php artisan l5-swagger:generate
php artisan serve
```

| Endpoint | URL |
|----------|-----|
| Web (Breeze + Livewire) | `http://localhost:8000` |
| API v1 health | `http://localhost:8000/api/v1/health` |
| Swagger UI | `http://localhost:8000/api/documentation` |

---

## Folder Structure

```
app/
├── Actions/
│   └── Action.php                    # Base single-purpose action
├── DTOs/
│   └── BaseDTO.php                   # Base data transfer object
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/
│   │   │   ├── ApiController.php     # Base API controller
│   │   │   ├── HealthController.php  # Infrastructure health check
│   │   │   └── Auth/
│   │   │       └── AuthController.php
│   │   └── Web/
│   │       └── WebController.php     # Base web controller
│   ├── Middleware/
│   │   └── ForceJsonResponse.php
│   ├── Requests/
│   │   └── Api/
│   │       ├── ApiFormRequest.php    # Base API form request
│   │       └── V1/Auth/
│   │           └── LoginRequest.php
│   └── Resources/
│       └── Api/
│           ├── BaseResource.php
│           └── UserResource.php
├── Models/
├── Providers/
│   ├── AppServiceProvider.php
│   └── RepositoryServiceProvider.php # Repository bindings
├── Repositories/
│   ├── Contracts/
│   │   └── RepositoryInterface.php
│   └── BaseRepository.php
├── Services/
│   └── BaseService.php
└── Support/
    └── ApiResponse.php               # Global API response helper

routes/
├── api.php                           # API entry → v1 prefix
├── api/v1.php                        # Versioned API routes
├── web.php                           # Breeze web routes
└── auth.php                          # Breeze auth routes

docs/
└── ARCHITECTURE.md
```

---

## Architectural Layers

### Request Flow (API)

```
HTTP Request
    → Middleware (ForceJsonResponse, Sanctum)
    → Form Request Validation (ApiFormRequest)
    → Controller (ApiController)
    → Service (business orchestration)
    → Repository (data access)
    → Model (Eloquent)
    → API Resource (response shaping)
    → ApiResponse (envelope)
```

### Request Flow (Web)

```
HTTP Request
    → Breeze middleware (auth, verified)
    → Livewire component / WebController
    → Service → Repository → Model
    → Blade view
```

---

## Global API Response Format

All `/api/*` responses use a consistent envelope via `App\Support\ApiResponse`:

### Success

```json
{
  "success": true,
  "message": "Success",
  "data": {},
  "meta": {},
  "errors": {}
}
```

### Error

```json
{
  "success": false,
  "message": "Validation failed",
  "data": null,
  "meta": {},
  "errors": {
    "email": ["The email field is required."]
  }
}
```

Exception rendering in `bootstrap/app.php` maps Laravel exceptions to this format for API routes.

---

## API Versioning

- Base prefix: `/api`
- Current version: `/api/v1`
- Route files: `routes/api.php` → `routes/api/v1.php`

Add future versions by creating `routes/api/v2.php` and registering in `routes/api.php`.

---

## Authentication

### Web (Breeze + Livewire)

- Session-based authentication
- Routes: `routes/web.php`, `routes/auth.php`
- Middleware: `auth`, `verified`

### API (Sanctum)

- Token-based bearer authentication
- Endpoints:
  - `POST /api/v1/auth/login` — issue token
  - `POST /api/v1/auth/logout` — revoke current token (auth required)
  - `GET /api/v1/auth/me` — current user (auth required)

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password","device_name":"postman"}'
```

---

## Base Classes

| Class | Purpose |
|-------|---------|
| `RepositoryInterface` | Contract for CRUD data access |
| `BaseRepository` | Eloquent-backed repository implementation |
| `BaseService` | Service layer base with repository injection |
| `BaseDTO` | Immutable data transfer between layers |
| `Action` | Single-responsibility command pattern |
| `ApiController` | API helpers + OpenAPI root annotations |
| `WebController` | Web controller base |
| `ApiFormRequest` | Validation with API error envelope |
| `BaseResource` | JSON resource base |
| `ApiResponse` | Standardized JSON response builder |

---

## Repository Binding Pattern

Register interface → implementation pairs in `RepositoryServiceProvider`:

```php
protected array $repositories = [
    DeviceRepositoryInterface::class => DeviceRepository::class,
];
```

When adding a feature:

1. Create `Contracts/{Entity}RepositoryInterface.php` extending `RepositoryInterface`
2. Create `{Entity}Repository.php` extending `BaseRepository`
3. Create `{Entity}Service.php` extending `BaseService`
4. Bind in `RepositoryServiceProvider`
5. Inject service into controller

---

## Swagger / OpenAPI

- Package: `darkaonline/l5-swagger`
- Annotations: PHP 8 attributes (`OpenApi\Attributes`)
- Root spec: `App\Http\Controllers\Api\V1\ApiController`
- Generate docs: `php artisan l5-swagger:generate`
- UI: `/api/documentation`

---

## Best Practices

### Controllers

- **Thin controllers** — delegate to services; no direct Eloquent queries
- API controllers extend `ApiController`; web controllers extend `WebController`
- Return responses only via `ApiResponse` or controller helper methods

### Services

- One service per domain aggregate (e.g. `DeviceService`)
- Orchestrate repositories, actions, and DTOs
- Throw domain exceptions; let the exception handler format API errors

### Repositories

- Encapsulate all database queries
- Never called directly from controllers
- Extend `BaseRepository` and add domain-specific query methods

### Form Requests

- All API input validation in `App\Http\Requests\Api\*`
- Extend `ApiFormRequest` for automatic validation error envelope
- Group by version: `Requests/Api/V1/{Feature}/`

### API Resources

- Transform models for API output in `App\Http\Resources\Api\*`
- Never expose sensitive fields (passwords, tokens)
- Use `UserResource` as the reference implementation

### DTOs

- Pass structured data between layers without leaking Eloquent models
- Implement `fromArray()` factory and `toArray()` serializer

### Actions

- Use for discrete, reusable operations (e.g. `AssignDeviceAction`)
- Single public `handle()` method
- Injectable via the container

### Security

- Sanctum tokens scoped per device/client
- Web routes protected by Breeze `auth` + `verified` middleware
- API routes use `auth:sanctum` for protected endpoints
- Run `composer audit` regularly; keep `laravel/framework` patched

---

## Adding a New Feature (Checklist)

1. **Migration** — `database/migrations/`
2. **Model** — `app/Models/`
3. **Repository** — interface + implementation
4. **Service** — business logic
5. **DTO** (optional) — complex input/output shapes
6. **Action** (optional) — single atomic operations
7. **Form Request** — `app/Http/Requests/Api/V1/{Feature}/`
8. **API Resource** — `app/Http/Resources/Api/`
9. **Controller** — `app/Http/Controllers/Api/V1/`
10. **Routes** — `routes/api/v1.php`
11. **OpenAPI attributes** — document endpoints
12. **Bind repository** — `RepositoryServiceProvider`
13. **Tests** — `tests/Feature/Api/V1/`

---

## Development Commands

```bash
# Run dev stack (server, queue, logs, vite)
composer dev

# Code style
./vendor/bin/pint

# Generate API docs
php artisan l5-swagger:generate

# Run tests
php artisan test
```
