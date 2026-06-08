<?php

namespace Database\Seeders;

use App\Models\DeviceStatus;
use Illuminate\Database\Seeder;

class DeviceStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Available', 'slug' => 'available', 'color' => '#22c55e', 'sort_order' => 1, 'description' => 'Ready for assignment'],
            ['name' => 'Assigned', 'slug' => 'assigned', 'color' => '#3b82f6', 'sort_order' => 2, 'description' => 'Currently assigned to an employee'],
            ['name' => 'In Repair', 'slug' => 'in-repair', 'color' => '#f59e0b', 'sort_order' => 3, 'description' => 'Under maintenance or repair'],
            ['name' => 'Retired', 'slug' => 'retired', 'color' => '#6b7280', 'sort_order' => 4, 'description' => 'Decommissioned from active use'],
            ['name' => 'Lost', 'slug' => 'lost', 'color' => '#ef4444', 'sort_order' => 5, 'description' => 'Reported lost or missing'],
            ['name' => 'Reserved', 'slug' => 'reserved', 'color' => '#8b5cf6', 'sort_order' => 6, 'description' => 'Reserved for upcoming assignment'],
        ];

        foreach ($statuses as $status) {
            DeviceStatus::query()->updateOrCreate(
                ['slug' => $status['slug']],
                array_merge($status, ['is_active' => true]),
            );
        }
    }
}
