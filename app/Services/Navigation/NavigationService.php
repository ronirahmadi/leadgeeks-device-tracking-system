<?php

namespace App\Services\Navigation;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class NavigationService
{
    /** @return list<array<string, mixed>> */
    public function forUser(?User $user): array
    {
        if (! $user) {
            return [];
        }

        $items = config('navigation', []);
        $filtered = [];

        foreach ($items as $item) {
            $entry = $this->filterItem($item, $user);
            if ($entry !== null) {
                $filtered[] = $entry;
            }
        }

        return $filtered;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>|null
     */
    private function filterItem(array $item, User $user): ?array
    {
        if (isset($item['children'])) {
            $children = [];
            foreach ($item['children'] as $child) {
                if ($this->canSee($user, $child['permission'] ?? null)) {
                    $children[] = $this->enrichRoute($child);
                }
            }

            if ($children === []) {
                return null;
            }

            return [
                'label' => $item['label'],
                'icon' => $item['icon'] ?? null,
                'children' => $children,
                'active' => $this->isGroupActive($children),
            ];
        }

        if (! $this->canSee($user, $item['permission'] ?? null)) {
            return null;
        }

        return $this->enrichRoute($item);
    }

    private function canSee(User $user, ?string $permission): bool
    {
        if ($permission === null) {
            return true;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->can($permission);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function enrichRoute(array $item): array
    {
        $route = $item['route'] ?? null;
        $item['url'] = $route && Route::has($route) ? route($route) : '#';
        $item['active'] = $route ? request()->routeIs($route.'*') || request()->routeIs($route) : false;

        return $item;
    }

    /**
     * @param  list<array<string, mixed>>  $children
     */
    private function isGroupActive(array $children): bool
    {
        foreach ($children as $child) {
            if ($child['active'] ?? false) {
                return true;
            }
        }

        return false;
    }
}
