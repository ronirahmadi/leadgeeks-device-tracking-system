<?php

namespace Tests\Feature\AssetManagement;

use App\Models\Device;
use App\Models\DeviceStatus;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BulkDeviceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::query()->where('email', 'admin@leadgeeks.com')->firstOrFail();
    }

    public function test_admin_can_bulk_update_device_status(): void
    {
        $devices = Device::query()->limit(2)->get();
        $newStatus = DeviceStatus::query()->where('slug', 'in-repair')->firstOrFail();

        Livewire::actingAs($this->admin)
            ->test(\App\Livewire\Devices\DeviceIndex::class)
            ->set('selected', $devices->pluck('id')->all())
            ->set('bulkStatusId', $newStatus->id)
            ->call('bulkUpdateStatus')
            ->assertHasNoErrors();

        foreach ($devices as $device) {
            $this->assertEquals($newStatus->id, $device->fresh()->status_id);
        }
    }

    public function test_employee_cannot_bulk_delete(): void
    {
        $employee = User::query()->where('email', 'sarah.johnson@leadgeeks.com')->firstOrFail();

        Livewire::actingAs($employee)
            ->test(\App\Livewire\Devices\DeviceIndex::class)
            ->set('selected', [Device::query()->value('id')])
            ->call('bulkDelete')
            ->assertForbidden();
    }
}
