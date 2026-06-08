<?php

namespace Database\Seeders;

use App\Models\DeviceType;
use Illuminate\Database\Seeder;

class DeviceTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Laptop', 'slug' => 'laptop', 'description' => 'Portable computers for mobile employees'],
            ['name' => 'Desktop', 'slug' => 'desktop', 'description' => 'Fixed workstation computers'],
            ['name' => 'Monitor', 'slug' => 'monitor', 'description' => 'External displays and screens'],
            ['name' => 'Mobile Phone', 'slug' => 'mobile-phone', 'description' => 'Company-issued smartphones'],
            ['name' => 'Tablet', 'slug' => 'tablet', 'description' => 'Portable tablets for field work'],
            ['name' => 'Printer', 'slug' => 'printer', 'description' => 'Office printers and multifunction devices'],
            ['name' => 'Network Equipment', 'slug' => 'network-equipment', 'description' => 'Routers, switches, and access points'],
        ];

        foreach ($types as $type) {
            DeviceType::query()->updateOrCreate(
                ['slug' => $type['slug']],
                array_merge($type, ['is_active' => true]),
            );
        }
    }
}
