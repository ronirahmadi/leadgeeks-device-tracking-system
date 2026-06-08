<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('employees.view');
    }

    public function view(User $user, User $model): bool
    {
        if ($user->can('employees.view')) {
            return true;
        }

        return $user->id === $model->id;
    }

    public function create(User $user): bool
    {
        return $user->can('employees.manage');
    }

    public function update(User $user, User $model): bool
    {
        return $user->can('employees.manage');
    }

    public function delete(User $user, User $model): bool
    {
        return $user->can('employees.manage') && $user->id !== $model->id;
    }
}
