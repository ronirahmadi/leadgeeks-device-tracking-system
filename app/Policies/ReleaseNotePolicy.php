<?php

namespace App\Policies;

use App\Models\ReleaseNote;
use App\Models\User;

class ReleaseNotePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('documentation.view');
    }

    public function manage(User $user): bool
    {
        return $user->can('release_notes.manage');
    }

    public function update(User $user, ReleaseNote $releaseNote): bool
    {
        return $user->can('release_notes.manage');
    }

    public function delete(User $user, ReleaseNote $releaseNote): bool
    {
        return $user->can('release_notes.manage');
    }
}
