<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\DeviceStatus;
use App\Models\DeviceType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $types = DeviceType::query()->pluck('id', 'slug');
        $statuses = DeviceStatus::query()->pluck('id', 'slug');
        $users = User::query()->pluck('id', 'employee_id');

        $devices = [
            [
                'asset_code' => 'AST-LAP-001',
                'serial_number' => 'SN-DELL-XPS-78421',
                'device_name' => 'Dell XPS 15',
                'device_type_id' => $types['laptop'],
                'assigned_user_id' => $users['EMP-1001'],
                'status_id' => $statuses['assigned'],
                'purchase_date' => '2024-01-15',
                'warranty_expiry' => '2027-01-15',
                'last_checked_date' => '2026-05-01',
                'location' => 'HQ - Floor 3, Desk 12',
                'notes' => 'Primary laptop for IT Manager',
            ],
            [
                'asset_code' => 'AST-LAP-002',
                'serial_number' => 'SN-MBP-M3-55210',
                'device_name' => 'MacBook Pro 14"',
                'device_type_id' => $types['laptop'],
                'assigned_user_id' => $users['EMP-1006'],
                'status_id' => $statuses['assigned'],
                'purchase_date' => '2024-06-10',
                'warranty_expiry' => '2027-06-10',
                'last_checked_date' => '2026-04-20',
                'location' => 'HQ - Server Room Adjacent',
                'notes' => 'Development and sysadmin machine',
            ],
            [
                'asset_code' => 'AST-DES-001',
                'serial_number' => 'SN-HP-Z4-33102',
                'device_name' => 'HP Z4 Workstation',
                'device_type_id' => $types['desktop'],
                'assigned_user_id' => $users['EMP-1003'],
                'status_id' => $statuses['assigned'],
                'purchase_date' => '2023-11-05',
                'warranty_expiry' => '2026-11-05',
                'last_checked_date' => '2026-03-15',
                'location' => 'HQ - Finance Dept',
                'notes' => 'Finance reporting workstation',
            ],
            [
                'asset_code' => 'AST-MON-001',
                'serial_number' => 'SN-LG-27UK-90211',
                'device_name' => 'LG UltraFine 27"',
                'device_type_id' => $types['monitor'],
                'assigned_user_id' => $users['EMP-1002'],
                'status_id' => $statuses['assigned'],
                'purchase_date' => '2024-02-20',
                'warranty_expiry' => '2027-02-20',
                'last_checked_date' => '2026-05-10',
                'location' => 'HQ - HR Office',
                'notes' => null,
            ],
            [
                'asset_code' => 'AST-PHN-001',
                'serial_number' => 'SN-IPH-15P-44100',
                'device_name' => 'iPhone 15 Pro',
                'device_type_id' => $types['mobile-phone'],
                'assigned_user_id' => $users['EMP-1004'],
                'status_id' => $statuses['assigned'],
                'purchase_date' => '2024-09-01',
                'warranty_expiry' => '2025-09-01',
                'last_checked_date' => '2026-06-01',
                'location' => 'Field - Operations',
                'notes' => 'Company line for operations lead',
            ],
            [
                'asset_code' => 'AST-TAB-001',
                'serial_number' => 'SN-IPAD-AIR-77832',
                'device_name' => 'iPad Air',
                'device_type_id' => $types['tablet'],
                'assigned_user_id' => $users['EMP-1005'],
                'status_id' => $statuses['assigned'],
                'purchase_date' => '2024-04-12',
                'warranty_expiry' => '2026-04-12',
                'last_checked_date' => '2026-04-01',
                'location' => 'HQ - Marketing',
                'notes' => 'Used for presentations and events',
            ],
            [
                'asset_code' => 'AST-LAP-003',
                'serial_number' => 'SN-LEN-T14-11903',
                'device_name' => 'Lenovo ThinkPad T14',
                'device_type_id' => $types['laptop'],
                'assigned_user_id' => null,
                'status_id' => $statuses['available'],
                'purchase_date' => '2025-01-08',
                'warranty_expiry' => '2028-01-08',
                'last_checked_date' => '2026-05-20',
                'location' => 'HQ - IT Storage Room',
                'notes' => 'Spare laptop ready for onboarding',
            ],
            [
                'asset_code' => 'AST-PRT-001',
                'serial_number' => 'SN-HP-M404-66001',
                'device_name' => 'HP LaserJet Pro M404',
                'device_type_id' => $types['printer'],
                'assigned_user_id' => null,
                'status_id' => $statuses['in-repair'],
                'purchase_date' => '2022-08-15',
                'warranty_expiry' => '2025-08-15',
                'last_checked_date' => '2026-05-25',
                'location' => 'HQ - Print Room',
                'notes' => 'Paper jam issue, sent for repair',
            ],
            [
                'asset_code' => 'AST-NET-001',
                'serial_number' => 'SN-CSW-9300-22001',
                'device_name' => 'Cisco Catalyst 9300',
                'device_type_id' => $types['network-equipment'],
                'assigned_user_id' => null,
                'status_id' => $statuses['assigned'],
                'purchase_date' => '2023-03-01',
                'warranty_expiry' => '2028-03-01',
                'last_checked_date' => '2026-06-01',
                'location' => 'HQ - Network Rack A',
                'notes' => 'Core switch for floor 1-3',
            ],
            [
                'asset_code' => 'AST-LAP-004',
                'serial_number' => 'SN-ASUS-ZB-00441',
                'device_name' => 'ASUS ZenBook 14',
                'device_type_id' => $types['laptop'],
                'assigned_user_id' => null,
                'status_id' => $statuses['lost'],
                'purchase_date' => '2023-05-20',
                'warranty_expiry' => '2026-05-20',
                'last_checked_date' => '2025-12-01',
                'location' => 'Unknown',
                'notes' => 'Reported lost during business travel Q4 2025',
            ],
            [
                'asset_code' => 'AST-MON-002',
                'serial_number' => 'SN-DELL-U272-33019',
                'device_name' => 'Dell UltraSharp 27"',
                'device_type_id' => $types['monitor'],
                'assigned_user_id' => null,
                'status_id' => $statuses['reserved'],
                'purchase_date' => '2025-02-14',
                'warranty_expiry' => '2028-02-14',
                'last_checked_date' => '2026-05-15',
                'location' => 'HQ - IT Storage Room',
                'notes' => 'Reserved for new hire starting July 2026',
            ],
        ];

        Device::withoutEvents(function () use ($devices) {
            foreach ($devices as $device) {
                Device::query()->updateOrCreate(
                    ['asset_code' => $device['asset_code']],
                    $device,
                );
            }
        });
    }
}
