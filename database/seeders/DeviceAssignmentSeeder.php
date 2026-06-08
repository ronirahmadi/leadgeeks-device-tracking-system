<?php

namespace Database\Seeders;

use App\Enums\AssignmentStatus;
use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DeviceAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@leadgeeks.com')->first();

        Device::query()->whereNotNull('assigned_user_id')->each(function (Device $device) use ($admin) {
            DeviceAssignment::query()->firstOrCreate(
                [
                    'device_id' => $device->id,
                    'assigned_to' => $device->assigned_user_id,
                    'status' => AssignmentStatus::Assigned,
                ],
                [
                    'assigned_by' => $admin?->id ?? $device->assigned_user_id,
                    'assigned_date' => $device->created_at?->toDateString() ?? now()->toDateString(),
                    'assignment_notes' => 'Initial assignment from inventory seed',
                ],
            );
        });
    }
}
