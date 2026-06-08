<?php

namespace App\Policies;

use App\Enums\DocumentationStatus;
use App\Models\Documentation;
use App\Models\User;

class DocumentationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('documentation.view');
    }

    public function view(User $user, Documentation $documentation): bool
    {
        if (! $user->can('documentation.view')) {
            return false;
        }

        if ($user->can('documentation.edit')) {
            return true;
        }

        if ($documentation->status !== DocumentationStatus::Published) {
            return false;
        }

        if ($documentation->roles()->count() === 0) {
            return true;
        }

        return $documentation->roles()->whereIn('roles.id', $user->roles()->pluck('id'))->exists();
    }

    public function create(User $user): bool
    {
        return $user->can('documentation.create');
    }

    public function update(User $user, Documentation $documentation): bool
    {
        return $user->can('documentation.edit');
    }

    public function delete(User $user, Documentation $documentation): bool
    {
        return $user->can('documentation.delete');
    }

    public function publish(User $user, Documentation $documentation): bool
    {
        return $user->can('documentation.publish');
    }
}
