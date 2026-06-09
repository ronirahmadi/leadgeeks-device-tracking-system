<?php

namespace Database\Seeders;

use App\Enums\EmploymentStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'employee_id' => 'EMP-1000',
                'name' => 'Super Admin',
                'email' => 'superadmin@leadgeeks.com',
                'department' => 'IT',
                'position' => 'Platform Owner',
                'phone' => '+62-812-1000-0000',
                'role' => UserRole::SuperAdmin,
                'spatie_role' => 'super-admin',
            ],
            [
                'employee_id' => 'EMP-1001',
                'name' => 'Admin User',
                'email' => 'admin@leadgeeks.com',
                'department' => 'IT',
                'position' => 'IT Manager',
                'phone' => '+62-812-1001-0001',
                'role' => UserRole::Admin,
                'spatie_role' => 'admin',
            ],
            [
                'employee_id' => 'EMP-1002',
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@leadgeeks.com',
                'department' => 'HR',
                'position' => 'HR Specialist',
                'phone' => '+62-812-1002-0002',
                'spatie_role' => 'employee',
            ],
            [
                'employee_id' => 'EMP-1003',
                'name' => 'Michael Chen',
                'email' => 'michael.chen@leadgeeks.com',
                'department' => 'Finance',
                'position' => 'Financial Analyst',
                'phone' => '+62-812-1003-0003',
                'spatie_role' => 'employee',
            ],
            [
                'employee_id' => 'EMP-1004',
                'name' => 'Diana Putri',
                'email' => 'diana.putri@leadgeeks.com',
                'department' => 'Operations',
                'position' => 'Operations Lead',
                'phone' => '+62-812-1004-0004',
                'spatie_role' => 'employee',
            ],
            [
                'employee_id' => 'EMP-1005',
                'name' => 'James Wilson',
                'email' => 'james.wilson@leadgeeks.com',
                'department' => 'Marketing',
                'position' => 'Marketing Coordinator',
                'phone' => '+62-812-1005-0005',
                'spatie_role' => 'employee',
            ],
            [
                'employee_id' => 'EMP-1006',
                'name' => 'Lisa Anderson',
                'email' => 'lisa.anderson@leadgeeks.com',
                'department' => 'IT',
                'position' => 'System Administrator',
                'phone' => '+62-812-1006-0006',
                'role' => UserRole::ITStaff,
                'spatie_role' => 'it-staff',
            ],
        ];

        foreach ($users as $userData) {
            $spatieRole = $userData['spatie_role'] ?? 'employee';
            unset($userData['spatie_role']);

            $user = User::query()->updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'role' => $userData['role'] ?? UserRole::Employee,
                    'employment_status' => EmploymentStatus::Active,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]),
            );

            $user->syncRoles([$spatieRole]);
        }
    }
}
