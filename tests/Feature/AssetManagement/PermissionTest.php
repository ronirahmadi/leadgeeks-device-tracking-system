<?php

namespace Tests\Feature\AssetManagement;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_employee_cannot_access_departments(): void
    {
        $employee = User::query()->where('email', 'sarah.johnson@leadgeeks.com')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('departments.index'))
            ->assertForbidden();
    }

    public function test_admin_can_access_departments(): void
    {
        $admin = User::query()->where('email', 'admin@leadgeeks.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('departments.index'))
            ->assertOk();
    }

    public function test_it_staff_can_access_maintenance(): void
    {
        $itStaff = User::query()->where('email', 'lisa.anderson@leadgeeks.com')->firstOrFail();

        $this->actingAs($itStaff)
            ->get(route('maintenance.index'))
            ->assertOk();
    }
}
