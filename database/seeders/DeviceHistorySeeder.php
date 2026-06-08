<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\DeviceHistory;
use App\Models\DeviceStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class DeviceHistorySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('employee_id', 'EMP-1001')->first();
        $statuses = DeviceStatus::query()->pluck('id', 'slug');
        $users = User::query()->pluck('id', 'employee_id');

        $devices = Device::query()->get()->keyBy('asset_code');

        $histories = [
            [
                'device' => 'AST-LAP-001',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_CREATED,
                'new_status_id' => $statuses['available'],
                'new_location' => 'HQ - IT Storage Room',
                'notes' => 'Device registered in asset inventory',
                'created_at' => '2024-01-15 09:00:00',
            ],
            [
                'device' => 'AST-LAP-001',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_ASSIGNED,
                'previous_status_id' => $statuses['available'],
                'new_status_id' => $statuses['assigned'],
                'new_assigned_user_id' => $users['EMP-1001'],
                'previous_location' => 'HQ - IT Storage Room',
                'new_location' => 'HQ - Floor 3, Desk 12',
                'notes' => 'Assigned to IT Manager upon registration',
                'created_at' => '2024-01-16 10:30:00',
            ],
            [
                'device' => 'AST-LAP-001',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_CHECKED,
                'notes' => 'Quarterly device audit completed',
                'metadata' => ['audit_result' => 'passed', 'battery_health' => '92%'],
                'created_at' => '2026-05-01 14:00:00',
            ],
            [
                'device' => 'AST-LAP-003',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_CREATED,
                'new_status_id' => $statuses['available'],
                'new_location' => 'HQ - IT Storage Room',
                'notes' => 'New spare laptop added to inventory',
                'created_at' => '2025-01-08 11:00:00',
            ],
            [
                'device' => 'AST-PRT-001',
                'performed_by_user_id' => $users['EMP-1006'],
                'action' => DeviceHistory::ACTION_STATUS_CHANGED,
                'previous_status_id' => $statuses['assigned'],
                'new_status_id' => $statuses['in-repair'],
                'notes' => 'Printer malfunction reported, status changed to In Repair',
                'created_at' => '2026-05-25 08:45:00',
            ],
            [
                'device' => 'AST-LAP-004',
                'performed_by_user_id' => $users['EMP-1004'],
                'action' => DeviceHistory::ACTION_STATUS_CHANGED,
                'previous_status_id' => $statuses['assigned'],
                'new_status_id' => $statuses['lost'],
                'previous_assigned_user_id' => $users['EMP-1004'],
                'new_assigned_user_id' => null,
                'previous_location' => 'Field - Operations',
                'new_location' => 'Unknown',
                'notes' => 'Device reported lost during Jakarta business trip',
                'created_at' => '2025-12-01 16:20:00',
            ],
            [
                'device' => 'AST-MON-002',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_STATUS_CHANGED,
                'previous_status_id' => $statuses['available'],
                'new_status_id' => $statuses['reserved'],
                'notes' => 'Reserved for upcoming new hire onboarding',
                'created_at' => '2026-05-15 09:30:00',
            ],
            [
                'device' => 'AST-PHN-001',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_ASSIGNED,
                'previous_status_id' => $statuses['available'],
                'new_status_id' => $statuses['assigned'],
                'new_assigned_user_id' => $users['EMP-1004'],
                'new_location' => 'Field - Operations',
                'notes' => 'Assigned to Operations Lead for field coordination',
                'created_at' => '2024-09-02 10:00:00',
            ],
            [
                'device' => 'AST-LAP-002',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_LOCATION_CHANGED,
                'previous_location' => 'HQ - Floor 3, Desk 8',
                'new_location' => 'HQ - Server Room Adjacent',
                'field' => 'location',
                'old_value' => 'HQ - Floor 3, Desk 8',
                'new_value' => 'HQ - Server Room Adjacent',
                'notes' => 'Relocated closer to server room for maintenance tasks',
                'created_at' => '2025-11-10 13:15:00',
            ],
            [
                'device' => 'AST-LAP-001',
                'performed_by_user_id' => $admin?->id,
                'action' => DeviceHistory::ACTION_NOTES_CHANGED,
                'field' => 'notes',
                'old_value' => 'Primary laptop for IT Manager',
                'new_value' => 'Primary laptop for IT Manager — quarterly audit passed',
                'notes' => 'Notes updated after quarterly audit',
                'created_at' => '2026-05-02 09:15:00',
            ],
        ];

        foreach ($histories as $history) {
            $device = $devices->get($history['device']);

            if (! $device) {
                continue;
            }

            $createdAt = $history['created_at'] ?? now();
            unset($history['device'], $history['created_at']);

            DeviceHistory::query()->create(array_merge($history, [
                'device_id' => $device->id,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]));
        }
    }
}
