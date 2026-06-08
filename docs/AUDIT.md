# Asset Management Platform — Audit & Transformation

## Shortcomings Identified (Pre-Transformation)

### Architecture
- Simple `admin` / `employee` enum roles without granular permissions
- No Spatie Permission or enterprise activity logging
- Device assignment history mixed into `device_histories` only; no dedicated assignment module
- No departments, maintenance, or warranty modules
- Missing audit fields (`created_by`, `updated_by`, `deleted_by`)

### UI/UX
- Breeze top-nav only; no fixed sidebar or SaaS admin shell
- No breadcrumb system, reusable cards/tables, or professional spacing
- Dashboard limited to 4 stat widgets
- Device list lacked bulk operations

### API & Reporting
- No APIs for assignments, maintenance, departments
- Reports limited to device CSV export
- Swagger missing new endpoints

### Performance
- Dashboard used multiple COUNT queries (partially optimized earlier)
- Lookup data fetched on every request

## Improvement Plan (Phased)

| Phase | Focus | Status |
|-------|-------|--------|
| 1 | Spatie RBAC + Activity Log + DB schema | ✅ Done |
| 2 | Admin layout shell + navigation | ✅ Done |
| 3 | Departments, Employees, Assignments, Maintenance | ✅ Core done |
| 4 | Enhanced dashboard + warranty reporting | ✅ Done |
| 5 | Bulk device ops + full CRUD forms | 🔜 Next |
| 6 | API v1 expansion + Swagger | 🔜 Next |
| 7 | Feature tests per module | 🔜 Next |

## Roles & Permissions

- **super-admin** — full access (Gate::before bypass)
- **admin** — full module access
- **it-staff** — asset operations, assignments, maintenance
- **employee** — view assigned devices, export, history

Permissions defined in `App\Enums\SystemPermission` and seeded via `RoleAndPermissionSeeder`.

## New Database Tables

- `departments`
- `device_assignments`
- `device_maintenances`
- `activity_log` (Spatie)
- `roles`, `permissions`, pivots (Spatie)

## Key Services

- `DeviceAssignmentService` — assign, return, transfer
- `DeviceMaintenanceService` — tickets and status workflow
- `DepartmentService`, `EmployeeService`, `WarrantyService`
- `NavigationService` — permission-aware sidebar
