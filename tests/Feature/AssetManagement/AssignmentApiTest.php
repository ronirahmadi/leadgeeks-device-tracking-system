<?php

namespace Tests\Feature\AssetManagement;

use App\Models\Device;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AssignmentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_list_assignments_via_api(): void
    {
        $admin = User::query()->where('email', 'admin@leadgeeks.com')->firstOrFail();
        Sanctum::actingAs($admin, ['*']);

        $response = $this->getJson('/api/v1/assignments');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data']);
    }

    public function test_admin_can_assign_device_via_api(): void
    {
        $admin = User::query()->where('email', 'admin@leadgeeks.com')->firstOrFail();
        $employee = User::query()->where('email', 'sarah.johnson@leadgeeks.com')->firstOrFail();
        $device = Device::query()->whereNull('assigned_user_id')->first()
            ?? Device::query()->firstOrFail();

        Sanctum::actingAs($admin, ['*']);

        $response = $this->postJson('/api/v1/assignments', [
            'device_id' => $device->id,
            'assigned_to' => $employee->id,
            'assignment_notes' => 'API test assignment',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertEquals($employee->id, $device->fresh()->assigned_user_id);
    }
}
