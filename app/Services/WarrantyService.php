<?php

namespace App\Services;

use App\Models\Device;
use App\Models\User;
use App\Services\Authorization\AuthorizationService;
use Illuminate\Support\Collection;

class WarrantyService
{
    public function __construct(
        private readonly AuthorizationService $authorization,
    ) {}

    public function expiringSoonCount(User $user, int $withinDays = 30): int
    {
        return $this->authorization->devicesForUser($user)
            ->warrantyExpiring($withinDays)
            ->count();
    }

    public function expiredCount(User $user): int
    {
        return $this->authorization->devicesForUser($user)
            ->warrantyExpired()
            ->count();
    }

    /** @return Collection<int, Device> */
    public function expiringWithin(User $user, int $days): Collection
    {
        return $this->authorization->devicesForUser($user)
            ->with(['deviceType:id,name', 'status:id,name', 'assignedUser:id,name,employee_id'])
            ->warrantyExpiring($days)
            ->orderBy('warranty_expiry')
            ->get();
    }

    /** @return array{within_30: int, within_60: int, expired: int} */
    public function summary(User $user): array
    {
        $base = $this->authorization->devicesForUser($user);
        $today = now()->toDateString();
        $in30 = now()->addDays(30)->toDateString();
        $in60 = now()->addDays(60)->toDateString();

        $row = (clone $base)->selectRaw('
            SUM(CASE WHEN warranty_expiry IS NOT NULL AND warranty_expiry BETWEEN ? AND ? THEN 1 ELSE 0 END) as within_30,
            SUM(CASE WHEN warranty_expiry IS NOT NULL AND warranty_expiry BETWEEN ? AND ? THEN 1 ELSE 0 END) as within_60,
            SUM(CASE WHEN warranty_expiry IS NOT NULL AND warranty_expiry < ? THEN 1 ELSE 0 END) as expired
        ', [$today, $in30, $today, $in60, $today])->first();

        return [
            'within_30' => (int) ($row->within_30 ?? 0),
            'within_60' => (int) ($row->within_60 ?? 0),
            'expired' => (int) ($row->expired ?? 0),
        ];
    }
}
