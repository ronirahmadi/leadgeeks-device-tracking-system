<?php

namespace App\Livewire\Devices;

use App\DTOs\DeviceFilterDTO;
use App\Models\Device;
use App\Services\DeviceService;
use App\Services\LookupCacheService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Devices')]
class DeviceIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(history: true)]
    public ?int $deviceTypeId = null;

    #[Url(history: true)]
    public ?int $statusId = null;

    #[Url(history: true)]
    public ?int $assignedUserId = null;

    #[Url(history: true)]
    public string $assigned = '';

    #[Url(history: true)]
    public string $sortBy = 'id';

    #[Url(history: true)]
    public string $sortDirection = 'desc';

    #[Url(history: true)]
    public int $perPage = 15;

    #[Url(history: true)]
    public bool $showTrashed = false;

    /** @var list<int> */
    public array $selected = [];

    public bool $selectAll = false;

    public ?int $bulkStatusId = null;

    public ?int $bulkAssignUserId = null;

    public function mount(): void
    {
        Gate::authorize('viewAny', Device::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->selected = [];
    }

    public function updatingDeviceTypeId(): void
    {
        $this->resetPage();
    }

    public function updatingStatusId(): void
    {
        $this->resetPage();
    }

    public function updatingAssignedUserId(): void
    {
        $this->resetPage();
    }

    public function updatingAssigned(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatingShowTrashed(): void
    {
        $this->resetPage();
        $this->reset(['selected', 'selectAll']);
    }

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $this->selected = $this->currentPageIds();
        } else {
            $this->selected = [];
        }
    }

    public function sortBy(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'deviceTypeId', 'statusId', 'assignedUserId', 'assigned', 'selected', 'selectAll']);
        $this->resetPage();
    }

    /** @return array<string, mixed> */
    public function exportQueryParams(): array
    {
        return array_filter([
            'search' => $this->search ?: null,
            'device_type_id' => $this->deviceTypeId,
            'status_id' => $this->statusId,
            'assigned_user_id' => $this->assignedUserId,
            'assigned' => $this->assigned ?: null,
            'sort_by' => $this->sortBy,
            'sort_direction' => $this->sortDirection,
        ], fn ($value) => filled($value));
    }

    public function delete(int $deviceId): void
    {
        $device = Device::query()->findOrFail($deviceId);
        Gate::authorize('delete', $device);

        app(DeviceService::class)->delete($device, auth()->user());

        session()->flash('status', 'Device deleted successfully.');
    }

    public function restore(int $deviceId): void
    {
        $device = Device::withTrashed()->findOrFail($deviceId);
        Gate::authorize('restore', $device);

        app(DeviceService::class)->restore($deviceId, auth()->user());

        session()->flash('status', 'Device restored successfully.');
    }

    public function bulkDelete(): void
    {
        Gate::authorize('bulk', Device::class);

        if ($this->selected === []) {
            return;
        }

        $count = app(DeviceService::class)->bulkDelete($this->selected, auth()->user());
        $this->reset(['selected', 'selectAll']);
        session()->flash('status', "{$count} device(s) deleted.");
    }

    public function bulkUpdateStatus(): void
    {
        Gate::authorize('bulk', Device::class);

        $this->validate(['bulkStatusId' => 'required|exists:device_statuses,id']);

        $count = app(DeviceService::class)->bulkUpdateStatus(
            $this->selected,
            (int) $this->bulkStatusId,
            auth()->user(),
        );

        $this->reset(['selected', 'selectAll', 'bulkStatusId']);
        session()->flash('status', "{$count} device(s) updated.");
    }

    public function bulkAssign(): void
    {
        Gate::authorize('bulk', Device::class);

        $this->validate(['bulkAssignUserId' => 'required|exists:users,id']);

        $count = app(DeviceService::class)->bulkAssign(
            $this->selected,
            (int) $this->bulkAssignUserId,
            auth()->user(),
        );

        $this->reset(['selected', 'selectAll', 'bulkAssignUserId']);
        session()->flash('status', "{$count} device(s) assigned.");
    }

    private function filtersDto(): DeviceFilterDTO
    {
        $assignedFilter = match ($this->assigned) {
            'yes' => true,
            'no' => false,
            default => null,
        };

        return DeviceFilterDTO::fromArray([
            'search' => $this->search ?: null,
            'device_type_id' => $this->deviceTypeId ?: null,
            'status_id' => $this->statusId ?: null,
            'assigned_user_id' => $this->assignedUserId ?: null,
            'assigned' => $assignedFilter,
            'only_trashed' => $this->showTrashed ? true : null,
            'sort_by' => $this->sortBy,
            'sort_direction' => $this->sortDirection,
            'per_page' => $this->perPage,
        ]);
    }

    /** @return list<int> */
    private function currentPageIds(): array
    {
        return app(DeviceService::class)
            ->list($this->filtersDto(), auth()->user())
            ->pluck('id')
            ->all();
    }

    public function render(): View
    {
        $filters = $this->filtersDto();

        $lookupCache = app(LookupCacheService::class);
        $user = auth()->user();

        return view('livewire.devices.device-index', [
            'devices' => app(DeviceService::class)->list($filters, $user),
            'deviceTypes' => $lookupCache->activeDeviceTypes(),
            'statuses' => $lookupCache->activeDeviceStatuses(),
            'users' => $lookupCache->usersForFilters(),
            'canManage' => $user->can('devices.update'),
            'canBulk' => $user->can('devices.bulk') && ! $this->showTrashed,
            'canRestore' => $user->can('devices.restore'),
            'exportUrl' => route('devices.export', $this->exportQueryParams()),
            'breadcrumbs' => [['label' => 'Assets'], ['label' => 'Devices']],
        ]);
    }
}
