<?php

namespace App\Services;

use App\Enums\FaqStatus;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class FaqService
{
    /** @return Collection<int, Faq> */
    public function published(?string $search = null): Collection
    {
        return Faq::query()
            ->published()
            ->search($search)
            ->ordered()
            ->get();
    }

    public function paginateAdmin(?string $search = null, ?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return Faq::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->search($search)
            ->ordered()
            ->paginate($perPage);
    }

    public function create(array $data, User $user): Faq
    {
        $data['created_by'] = $user->id;
        $data['updated_by'] = $user->id;

        return Faq::query()->create($data);
    }

    public function update(Faq $faq, array $data, User $user): Faq
    {
        $data['updated_by'] = $user->id;
        $faq->update($data);

        return $faq->fresh();
    }

    public function delete(Faq $faq): void
    {
        $faq->delete();
    }

    public function reorder(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            Faq::query()->whereKey($id)->update(['sort_order' => $index + 1]);
        }
    }
}
