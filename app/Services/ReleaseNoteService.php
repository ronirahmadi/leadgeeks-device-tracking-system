<?php

namespace App\Services;

use App\Models\ReleaseNote;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ReleaseNoteService
{
    /** @return Collection<int, ReleaseNote> */
    public function published(): Collection
    {
        return ReleaseNote::query()->published()->latestFirst()->get();
    }

    public function paginateAdmin(int $perPage = 15): LengthAwarePaginator
    {
        return ReleaseNote::query()->latestFirst()->paginate($perPage);
    }

    public function create(array $data, User $user): ReleaseNote
    {
        $data['created_by'] = $user->id;
        $data['updated_by'] = $user->id;

        return ReleaseNote::query()->create($data);
    }

    public function update(ReleaseNote $note, array $data, User $user): ReleaseNote
    {
        $data['updated_by'] = $user->id;
        $note->update($data);

        return $note->fresh();
    }

    public function delete(ReleaseNote $note): void
    {
        $note->delete();
    }

    public function publish(ReleaseNote $note, User $user): ReleaseNote
    {
        $note->update(['is_published' => true, 'updated_by' => $user->id]);

        return $note->fresh();
    }

    public function unpublish(ReleaseNote $note, User $user): ReleaseNote
    {
        $note->update(['is_published' => false, 'updated_by' => $user->id]);

        return $note->fresh();
    }
}
