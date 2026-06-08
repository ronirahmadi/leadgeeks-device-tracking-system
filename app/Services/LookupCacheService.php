<?php

namespace App\Services;

use App\Models\Department;
use App\Models\DeviceStatus;
use App\Models\DeviceType;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class LookupCacheService
{
    /**
     * @return Collection<int, DeviceType>
     */
    public function activeDeviceTypes(): Collection
    {
        return Cache::remember(
            'lookups.device_types.active',
            $this->lookupTtl(),
            fn () => DeviceType::query()->active()->ordered()->get(['id', 'name', 'slug']),
        );
    }

    /**
     * @return Collection<int, DeviceStatus>
     */
    public function activeDeviceStatuses(): Collection
    {
        return Cache::remember(
            'lookups.device_statuses.active',
            $this->lookupTtl(),
            fn () => DeviceStatus::query()->active()->ordered()->get(['id', 'name', 'slug', 'color']),
        );
    }

    /**
     * @return Collection<int, Department>
     */
    public function activeDepartments(): Collection
    {
        return Cache::remember(
            'lookups.departments.active',
            $this->lookupTtl(),
            fn () => Department::query()->active()->ordered()->get(['id', 'name']),
        );
    }

    /**
     * @return Collection<int, User>
     */
    public function usersForFilters(): Collection
    {
        return Cache::remember(
            'lookups.users.for_filters',
            $this->lookupTtl(),
            fn () => User::query()->orderBy('name')->get(['id', 'name', 'employee_id']),
        );
    }

    private function lookupTtl(): int
    {
        return (int) config('dashboard.lookup_cache_ttl', 3600);
    }
}
