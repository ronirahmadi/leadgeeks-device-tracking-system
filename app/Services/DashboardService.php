<?php

namespace App\Services;

use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\DeviceHistory;
use App\Models\DeviceMaintenance;
use App\Models\DeviceStatus;
use App\Models\DeviceType;
use App\Models\User;
use App\Enums\MaintenanceStatus;
use App\Enums\AssignmentStatus;
use App\Services\Authorization\AuthorizationService;
use App\Support\DashboardCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    private const RECENT_ACTIVITIES_LIMIT = 8;

    private const RECENT_DEVICES_LIMIT = 6;

    public function __construct(
        private readonly AuthorizationService $authorization,
    ) {}

    public function getWebDashboard(User $user): array
    {
        $cached = Cache::remember(
            DashboardCache::key('web', $user),
            DashboardCache::ttl(),
            fn () => $this->buildCachedWebPayload($user),
        );

        return array_merge($cached, [
            'recent_activities' => $this->recentActivities($user),
            'recent_device_updates' => $this->recentDeviceUpdates($user),
            'recent_assignments' => $this->recentAssignments($user),
            'recent_maintenance' => $this->recentMaintenance($user),
            'is_admin' => $user->canManageAssets(),
        ]);
    }

    public function getSummary(User $user): array
    {
        return Cache::remember(
            DashboardCache::key('api.summary', $user),
            DashboardCache::ttl(),
            fn () => $this->buildApiSummary($user),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function buildCachedWebPayload(User $user): array
    {
        return [
            'stats' => $this->deviceStats($user, includeWarranty: true, includeRetired: true),
            'status_summary' => $this->statusSummary($user),
            'type_distribution' => $this->typeDistribution($user),
            'department_distribution' => $this->departmentDistribution($user),
            'most_assigned_types' => $this->mostAssignedTypes($user),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildApiSummary(User $user): array
    {
        $stats = $this->deviceStats($user, includeWarranty: true);

        $summary = [
            'total_devices' => $stats['total'],
            'assigned_devices' => $stats['assigned'],
            'unassigned_devices' => $stats['unassigned'],
            'in_repair_devices' => $stats['in_repair'],
            'warranty_expiring_devices' => $stats['warranty_expiring'] ?? 0,
            'warranty_expired_devices' => $stats['warranty_expired'] ?? 0,
            'role' => $user->role->value,
        ];

        if ($user->isAdmin()) {
            $summary['devices_by_status'] = $this->devicesByStatus();
            $summary['devices_by_type'] = $this->devicesByType();
        } else {
            $summary['recent_devices'] = Device::query()
                ->accessibleBy($user)
                ->with(['deviceType:id,name', 'status:id,name'])
                ->select(['id', 'asset_code', 'device_name', 'device_type_id', 'status_id', 'updated_at'])
                ->latest('updated_at')
                ->limit(5)
                ->get()
                ->map(fn (Device $device) => [
                    'id' => $device->id,
                    'asset_code' => $device->asset_code,
                    'device_name' => $device->device_name,
                    'status' => $device->status?->name,
                    'device_type' => $device->deviceType?->name,
                ])
                ->values()
                ->all();
        }

        return $summary;
    }

    /**
     * @return array<string, int>
     */
    private function deviceStats(User $user, bool $includeWarranty = false, bool $includeRetired = false): array
    {
        $query = $this->authorization->devicesForUser($user);
        $inRepairStatusId = $this->inRepairStatusId() ?? 0;
        $retiredStatusId = $this->statusIdBySlug(DeviceStatus::SLUG_RETIRED) ?? 0;
        $bindings = [$inRepairStatusId, $retiredStatusId];

        $sql = '
            COUNT(*) as total,
            SUM(CASE WHEN assigned_user_id IS NOT NULL THEN 1 ELSE 0 END) as assigned,
            SUM(CASE WHEN assigned_user_id IS NULL THEN 1 ELSE 0 END) as unassigned,
            SUM(CASE WHEN status_id = ? THEN 1 ELSE 0 END) as in_repair,
            SUM(CASE WHEN status_id = ? THEN 1 ELSE 0 END) as retired
        ';

        if ($includeWarranty) {
            $today = now()->toDateString();
            $expiringEnd = now()->addDays(Device::WARRANTY_EXPIRING_DAYS)->toDateString();

            $sql .= ',
                SUM(CASE WHEN warranty_expiry IS NOT NULL AND warranty_expiry BETWEEN ? AND ? THEN 1 ELSE 0 END) as warranty_expiring,
                SUM(CASE WHEN warranty_expiry IS NOT NULL AND warranty_expiry < ? THEN 1 ELSE 0 END) as warranty_expired
            ';
            $bindings = array_merge($bindings, [$today, $expiringEnd, $today]);
        }

        $row = (clone $query)->selectRaw($sql, $bindings)->first();

        $stats = [
            'total' => (int) ($row->total ?? 0),
            'assigned' => (int) ($row->assigned ?? 0),
            'unassigned' => (int) ($row->unassigned ?? 0),
            'in_repair' => (int) ($row->in_repair ?? 0),
            'retired' => (int) ($row->retired ?? 0),
            'maintenance_in_progress' => $this->maintenanceInProgressCount($user),
        ];

        if ($includeWarranty) {
            $stats['warranty_expiring'] = (int) ($row->warranty_expiring ?? 0);
            $stats['warranty_expired'] = (int) ($row->warranty_expired ?? 0);
        }

        return $stats;
    }

    private function maintenanceInProgressCount(User $user): int
    {
        if (! $user->canManageAssets()) {
            return DeviceMaintenance::query()
                ->open()
                ->whereHas('device', fn ($q) => $q->where('assigned_user_id', $user->id))
                ->count();
        }

        return DeviceMaintenance::query()
            ->where('maintenance_status', MaintenanceStatus::InProgress)
            ->count();
    }

    private function statusIdBySlug(string $slug): ?int
    {
        return Cache::remember(
            "lookups.device_status.{$slug}_id",
            config('dashboard.lookup_cache_ttl', 3600),
            fn () => DeviceStatus::query()->where('slug', $slug)->value('id'),
        );
    }

    private function inRepairStatusId(): ?int
    {
        return Cache::remember(
            'lookups.device_status.in_repair_id',
            config('dashboard.lookup_cache_ttl', 3600),
            fn () => DeviceStatus::query()
                ->where('slug', DeviceStatus::SLUG_IN_REPAIR)
                ->value('id'),
        );
    }

    private function recentActivities(User $user): Collection
    {
        return DeviceHistory::query()
            ->with([
                'device:id,asset_code,device_name',
                'performedBy:id,name,employee_id',
            ])
            ->when(! $user->isAdmin(), fn (Builder $query) => $query->accessibleBy($user))
            ->latest()
            ->limit(self::RECENT_ACTIVITIES_LIMIT)
            ->get();
    }

    private function recentDeviceUpdates(User $user): Collection
    {
        return Device::query()
            ->accessibleBy($user)
            ->with(['deviceType:id,name', 'status:id,name'])
            ->select(['id', 'asset_code', 'device_name', 'device_type_id', 'status_id', 'updated_at'])
            ->latest('updated_at')
            ->limit(self::RECENT_DEVICES_LIMIT)
            ->get();
    }

    private function statusSummary(User $user): Collection
    {
        return DeviceStatus::query()
            ->active()
            ->ordered()
            ->select(['id', 'name', 'slug', 'color', 'sort_order'])
            ->withCount(['devices' => function (Builder $query) use ($user) {
                $query->accessibleBy($user);
            }])
            ->get();
    }

    private function devicesByStatus(): array
    {
        return DeviceStatus::query()
            ->active()
            ->ordered()
            ->select(['id', 'name', 'slug'])
            ->withCount('devices')
            ->get()
            ->map(fn (DeviceStatus $status) => [
                'id' => $status->id,
                'name' => $status->name,
                'slug' => $status->slug,
                'count' => $status->devices_count,
            ])
            ->values()
            ->all();
    }

    private function recentAssignments(User $user): Collection
    {
        return DeviceAssignment::query()
            ->with(['device:id,asset_code,device_name', 'assignee:id,name', 'assigner:id,name'])
            ->when(! $user->canManageAssets(), fn ($q) => $q->where('assigned_to', $user->id))
            ->latest()
            ->limit(6)
            ->get();
    }

    private function recentMaintenance(User $user): Collection
    {
        return DeviceMaintenance::query()
            ->with(['device:id,asset_code,device_name', 'reporter:id,name'])
            ->when(! $user->canManageAssets(), fn ($q) => $q->whereHas('device', fn ($d) => $d->where('assigned_user_id', $user->id)))
            ->latest()
            ->limit(6)
            ->get();
    }

    /** @return list<array{name: string, count: int}> */
    private function typeDistribution(User $user): array
    {
        return DeviceType::query()
            ->active()
            ->ordered()
            ->withCount(['devices' => fn ($q) => $q->accessibleBy($user)])
            ->get()
            ->map(fn (DeviceType $type) => ['name' => $type->name, 'count' => $type->devices_count])
            ->values()
            ->all();
    }

    /** @return list<array{name: string, count: int}> */
    private function departmentDistribution(User $user): array
    {
        if (! $user->canManageAssets()) {
            return [];
        }

        return DB::table('users')
            ->leftJoin('devices', 'devices.assigned_user_id', '=', 'users.id')
            ->whereNull('users.deleted_at')
            ->whereNull('devices.deleted_at')
            ->whereNotNull('users.department')
            ->groupBy('users.department')
            ->select('users.department as name', DB::raw('COUNT(devices.id) as count'))
            ->orderByDesc('count')
            ->limit(8)
            ->get()
            ->map(fn ($row) => ['name' => $row->name, 'count' => (int) $row->count])
            ->all();
    }

    /** @return list<array{name: string, count: int}> */
    private function mostAssignedTypes(User $user): array
    {
        return DB::table('device_types')
            ->join('devices', 'devices.device_type_id', '=', 'device_types.id')
            ->whereNull('devices.deleted_at')
            ->whereNotNull('devices.assigned_user_id')
            ->when(! $user->canManageAssets(), fn ($q) => $q->where('devices.assigned_user_id', $user->id))
            ->groupBy('device_types.id', 'device_types.name')
            ->select('device_types.name', DB::raw('COUNT(devices.id) as count'))
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->map(fn ($row) => ['name' => $row->name, 'count' => (int) $row->count])
            ->all();
    }

    private function devicesByType(): array
    {
        return DB::table('device_types')
            ->leftJoin('devices', function ($join) {
                $join->on('devices.device_type_id', '=', 'device_types.id')
                    ->whereNull('devices.deleted_at');
            })
            ->whereNull('device_types.deleted_at')
            ->where('device_types.is_active', true)
            ->groupBy('device_types.id', 'device_types.name', 'device_types.slug')
            ->orderBy('device_types.name')
            ->select([
                'device_types.id',
                'device_types.name',
                'device_types.slug',
                DB::raw('COUNT(devices.id) as count'),
            ])
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'name' => $row->name,
                'slug' => $row->slug,
                'count' => (int) $row->count,
            ])
            ->values()
            ->all();
    }
}
