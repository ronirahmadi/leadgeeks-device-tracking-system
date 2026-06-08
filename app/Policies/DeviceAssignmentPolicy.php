<?php

namespace App\Policies;

use App\Models\DeviceAssignment;
use App\Models\User;

class DeviceAssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('assignments.view');
    }

    public function view(User $user, DeviceAssignment $assignment): bool
    {
        if (! $user->can('assignments.view')) {
            return false;
        }

        if ($user->canManageAssets()) {
            return true;
        }

        return $assignment->assigned_to === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('assignments.manage');
    }

    public function update(User $user, DeviceAssignment $assignment): bool
    {
        return $user->can('assignments.manage');
    }
}
