# Database Design — Device Tracking System

## ERD

```mermaid
erDiagram
    users {
        bigint id PK
        string employee_id UK
        string name
        string email UK
        string department
        string position
        string phone
        timestamp email_verified_at
        string password
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    device_types {
        bigint id PK
        string name
        string slug UK
        text description
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    device_statuses {
        bigint id PK
        string name
        string slug UK
        string color
        text description
        boolean is_active
        smallint sort_order
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    devices {
        bigint id PK
        string asset_code UK
        string serial_number UK
        string device_name
        bigint device_type_id FK
        bigint assigned_user_id FK
        bigint status_id FK
        date purchase_date
        date warranty_expiry
        date last_checked_date
        string location
        text notes
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    device_histories {
        bigint id PK
        bigint device_id FK
        bigint performed_by_user_id FK
        string action
        bigint previous_status_id FK
        bigint new_status_id FK
        bigint previous_assigned_user_id FK
        bigint new_assigned_user_id FK
        string previous_location
        string new_location
        text notes
        json metadata
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    device_types ||--o{ devices : "has many"
    device_statuses ||--o{ devices : "has many"
    users ||--o{ devices : "assigned to"
    devices ||--o{ device_histories : "tracks"
    users ||--o{ device_histories : "performed by"
    device_statuses ||--o{ device_histories : "previous status"
    device_statuses ||--o{ device_histories : "new status"
    users ||--o{ device_histories : "previous assignee"
    users ||--o{ device_histories : "new assignee"
```

---

## Table Summary

| Table | Soft Deletes | Purpose |
|-------|-------------|---------|
| `users` | Yes | Employees / system users |
| `device_types` | Yes | Lookup: Laptop, Desktop, Monitor, etc. |
| `device_statuses` | Yes | Lookup: Available, Assigned, In Repair, etc. |
| `devices` | Yes | Core asset registry |
| `device_histories` | Yes | Audit trail for device lifecycle events |

---

## Foreign Keys

| Column | References | On Delete |
|--------|-----------|-----------|
| `devices.device_type_id` | `device_types.id` | RESTRICT |
| `devices.status_id` | `device_statuses.id` | RESTRICT |
| `devices.assigned_user_id` | `users.id` | SET NULL |
| `device_histories.device_id` | `devices.id` | CASCADE |
| `device_histories.performed_by_user_id` | `users.id` | SET NULL |
| `device_histories.previous_status_id` | `device_statuses.id` | SET NULL |
| `device_histories.new_status_id` | `device_statuses.id` | SET NULL |
| `device_histories.previous_assigned_user_id` | `users.id` | SET NULL |
| `device_histories.new_assigned_user_id` | `users.id` | SET NULL |

---

## Indexes

### `users`
| Index | Columns | Type |
|-------|---------|------|
| `users_employee_id_unique` | `employee_id` | UNIQUE |
| `users_email_unique` | `email` | UNIQUE |

### `device_types`
| Index | Columns |
|-------|---------|
| `device_types_slug_unique` | `slug` |
| `device_types_name_index` | `name` |
| `device_types_is_active_index` | `is_active` |

### `device_statuses`
| Index | Columns |
|-------|---------|
| `device_statuses_slug_unique` | `slug` |
| `device_statuses_name_index` | `name` |
| `device_statuses_is_active_index` | `is_active` |
| `device_statuses_sort_order_index` | `sort_order` |

### `devices`
| Index | Columns | Type |
|-------|---------|------|
| `devices_asset_code_unique` | `asset_code` | UNIQUE |
| `devices_serial_number_unique` | `serial_number` | UNIQUE |
| `devices_device_type_id_index` | `device_type_id` | INDEX |
| `devices_assigned_user_id_index` | `assigned_user_id` | INDEX |
| `devices_status_id_index` | `status_id` | INDEX |
| `devices_status_id_device_type_id_index` | `status_id`, `device_type_id` | COMPOSITE |
| `devices_location_index` | `location` | INDEX |
| `devices_last_checked_date_index` | `last_checked_date` | INDEX |

### `device_histories`
| Index | Columns |
|-------|---------|
| `device_histories_device_id_index` | `device_id` |
| `device_histories_action_index` | `action` |
| `device_histories_performed_by_user_id_index` | `performed_by_user_id` |
| `device_histories_created_at_index` | `created_at` |
| `device_histories_device_id_created_at_index` | `device_id`, `created_at` |

---

## Device History Actions

| Action | Description |
|--------|-------------|
| `created` | Device registered in system |
| `updated` | General field update |
| `assigned` | Device assigned to employee |
| `unassigned` | Device returned / unassigned |
| `status_changed` | Status transition |
| `location_changed` | Physical location update |
| `checked` | Audit / inspection performed |
| `deleted` | Soft delete event |
| `restored` | Restored from soft delete |

---

## Migration Files

```
database/migrations/
├── 0001_01_01_000000_create_users_table.php          (base)
├── 2026_06_08_100000_add_employee_fields_to_users_table.php
├── 2026_06_08_100001_create_device_types_table.php
├── 2026_06_08_100002_create_device_statuses_table.php
├── 2026_06_08_100003_create_devices_table.php
└── 2026_06_08_100004_create_device_histories_table.php
```

---

## Seeders

```
database/seeders/
├── DatabaseSeeder.php
├── DeviceTypeSeeder.php      → 7 types
├── DeviceStatusSeeder.php    → 6 statuses
├── UserSeeder.php            → 6 employees
├── DeviceSeeder.php          → 11 devices
└── DeviceHistorySeeder.php   → 9 audit records
```

### Run

```bash
php artisan migrate
php artisan db:seed
```

### Default credentials

| Email | Password | Role |
|-------|----------|------|
| `admin@leadgeeks.com` | `password` | IT Manager |

All seeded users use password: `password`
