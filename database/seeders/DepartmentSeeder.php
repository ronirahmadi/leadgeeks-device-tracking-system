<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@leadgeeks.com')->first();

        $departments = [
            ['name' => 'Information Technology', 'description' => 'IT infrastructure and support', 'manager_id' => $admin?->id],
            ['name' => 'Human Resources', 'description' => 'People operations and recruitment'],
            ['name' => 'Finance', 'description' => 'Financial planning and accounting'],
            ['name' => 'Operations', 'description' => 'Field and logistics operations'],
            ['name' => 'Marketing', 'description' => 'Brand and communications'],
        ];

        foreach ($departments as $data) {
            Department::query()->updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, ['is_active' => true]),
            );
        }

        $it = Department::query()->where('slug', 'information-technology')->first();
        if ($it && $admin) {
            User::query()->where('email', 'admin@leadgeeks.com')->update([
                'department_id' => $it->id,
                'employment_status' => 'active',
            ]);
        }
    }
}
