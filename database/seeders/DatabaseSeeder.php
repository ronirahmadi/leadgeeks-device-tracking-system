<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            DepartmentSeeder::class,
            DeviceTypeSeeder::class,
            DeviceStatusSeeder::class,
            UserSeeder::class,
            DeviceSeeder::class,
            DeviceHistorySeeder::class,
            DeviceAssignmentSeeder::class,
            DeviceMaintenanceSeeder::class,
            DocumentationSeeder::class,
        ]);
    }
}
