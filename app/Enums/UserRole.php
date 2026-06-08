<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super-admin';
    case Admin = 'admin';
    case ITStaff = 'it-staff';
    case Employee = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Administrator',
            self::ITStaff => 'IT Staff',
            self::Employee => 'Employee',
        };
    }

    public function isAdmin(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin], true);
    }

    public function isEmployee(): bool
    {
        return $this === self::Employee;
    }

    public function isITStaff(): bool
    {
        return $this === self::ITStaff;
    }

    public function isSuperAdmin(): bool
    {
        return $this === self::SuperAdmin;
    }

    public function canManageAssets(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin, self::ITStaff], true);
    }
}
