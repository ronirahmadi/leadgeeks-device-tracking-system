<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardCache
{
    private const VERSION_KEY = 'dashboard.cache_version';

    public static function ttl(): int
    {
        return (int) config('dashboard.cache_ttl', 300);
    }

    public static function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 1);
    }

    public static function bump(): void
    {
        if (! Cache::has(self::VERSION_KEY)) {
            Cache::forever(self::VERSION_KEY, 2);

            return;
        }

        Cache::increment(self::VERSION_KEY);
    }

    public static function key(string $scope, User $user): string
    {
        return sprintf('dashboard.%s.user.%d.v%d', $scope, $user->id, self::version());
    }
}
