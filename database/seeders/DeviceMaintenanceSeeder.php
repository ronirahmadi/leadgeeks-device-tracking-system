<?php

namespace Database\Seeders;

use App\Enums\MaintenanceStatus;
use App\Models\Device;
use App\Models\DeviceMaintenance;
use App\Models\User;
use Illuminate\Database\Seeder;

class DeviceMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $reporter = User::query()->where('email', 'lisa.anderson@leadgeeks.com')->first();
        $printer = Device::query()->where('asset_code', 'AST-PRT-001')->first();

        if ($printer && $reporter) {
            DeviceMaintenance::query()->firstOrCreate(
                ['device_id' => $printer->id, 'issue_description' => 'Paper jam and fuser error'],
                [
                    'reported_by' => $reporter->id,
                    'assigned_technician' => $reporter->id,
                    'maintenance_status' => MaintenanceStatus::InProgress,
                    'repair_date' => '2026-05-25',
                    'cost' => 150000,
                    'notes' => 'Awaiting replacement parts',
                ],
            );
        }
    }
}
