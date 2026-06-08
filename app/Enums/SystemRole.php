<?php

namespace App\Enums;

enum SystemRole: string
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

    /** @return list<string> */
    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
