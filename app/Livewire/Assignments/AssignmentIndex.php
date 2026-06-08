<?php

namespace App\Livewire\Assignments;

use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\User;
use App\Services\DeviceAssignmentService;
use App\Services\LookupCacheService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Device Assignments')]
class AssignmentIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $showAssignForm = false;

    public bool $showReturnForm = false;

    public ?int $assignDeviceId = null;

    public ?int $assignUserId = null;

    public string $assignNotes = '';

    public ?int $returnDeviceId = null;

    public string $returnNotes = '';

    public function assignDevice(DeviceAssignmentService $service): void
    {
        Gate::authorize('create', DeviceAssignment::class);

        $this->validate([
            'assignDeviceId' => 'required|exists:devices,id',
            'assignUserId' => 'required|exists:users,id',
            'assignNotes' => 'nullable|string|max:1000',
        ]);

        $device = Device::query()->findOrFail($this->assignDeviceId);
        $assignee = User::query()->findOrFail($this->assignUserId);

        $service->assign($device, $assignee, auth()->user(), $this->assignNotes ?: null);

        $this->reset(['showAssignForm', 'assignDeviceId', 'assignUserId', 'assignNotes']);
        session()->flash('status', 'Device assigned successfully.');
    }

    public function returnDevice(DeviceAssignmentService $service): void
    {
        Gate::authorize('create', DeviceAssignment::class);

        $this->validate([
            'returnDeviceId' => 'required|exists:devices,id',
            'returnNotes' => 'nullable|string|max:1000',
        ]);

        $device = Device::query()->findOrFail($this->returnDeviceId);
        $assignment = $service->returnDevice($device, auth()->user(), $this->returnNotes ?: null);

        if ($assignment === null) {
            $this->addError('returnDeviceId', 'This device has no active assignment.');

            return;
        }

        $this->reset(['showReturnForm', 'returnDeviceId', 'returnNotes']);
        session()->flash('status', 'Device returned successfully.');
    }

    public function returnFromRow(int $deviceId, DeviceAssignmentService $service): void
    {
        Gate::authorize('create', DeviceAssignment::class);

        $device = Device::query()->findOrFail($deviceId);
        $assignment = $service->returnDevice($device, auth()->user(), 'Returned from assignments list');

        if ($assignment === null) {
            session()->flash('status', 'No active assignment found for this device.');

            return;
        }

        session()->flash('status', 'Device returned successfully.');
    }

    public function render(DeviceAssignmentService $service, LookupCacheService $lookup): View
    {
        $user = auth()->user();

        return view('livewire.assignments.assignment-index', [
            'assignments' => $service->paginate(15, $this->search ?: null),
            'devices' => Device::query()->accessibleBy($user)->orderBy('asset_code')->get(['id', 'asset_code', 'device_name', 'assigned_user_id']),
            'assignedDevices' => Device::query()->accessibleBy($user)->assigned()->orderBy('asset_code')->get(['id', 'asset_code', 'device_name']),
            'users' => $lookup->usersForFilters(),
            'canManage' => $user->can('assignments.manage'),
            'breadcrumbs' => [['label' => 'Assets'], ['label' => 'Assignments']],
        ]);
    }
}
