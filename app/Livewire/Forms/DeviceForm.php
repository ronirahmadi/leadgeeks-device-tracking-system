<?php

namespace App\Livewire\Forms;

use App\Models\Device;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DeviceForm extends Form
{
    public ?Device $device = null;

    #[Validate('required|string|max:50')]
    public string $asset_code = '';

    #[Validate('required|string|max:100')]
    public string $serial_number = '';

    #[Validate('required|string|max:150')]
    public string $device_name = '';

    #[Validate('required|integer|exists:device_types,id')]
    public ?int $device_type_id = null;

    #[Validate('nullable|integer|exists:users,id')]
    public ?int $assigned_user_id = null;

    #[Validate('required|integer|exists:device_statuses,id')]
    public ?int $status_id = null;

    #[Validate('nullable|date')]
    public ?string $purchase_date = null;

    #[Validate('nullable|date')]
    public ?string $warranty_expiry = null;

    #[Validate('nullable|date')]
    public ?string $last_checked_date = null;

    #[Validate('nullable|string|max:150')]
    public ?string $location = null;

    #[Validate('nullable|string')]
    public ?string $notes = null;

    public function setDevice(Device $device): void
    {
        $this->device = $device;
        $this->asset_code = $device->asset_code;
        $this->serial_number = $device->serial_number;
        $this->device_name = $device->device_name;
        $this->device_type_id = $device->device_type_id;
        $this->assigned_user_id = $device->assigned_user_id;
        $this->status_id = $device->status_id;
        $this->purchase_date = $device->purchase_date?->toDateString();
        $this->warranty_expiry = $device->warranty_expiry?->toDateString();
        $this->last_checked_date = $device->last_checked_date?->toDateString();
        $this->location = $device->location;
        $this->notes = $device->notes;
    }

    public function rules(): array
    {
        $deviceId = $this->device?->id;

        return [
            'asset_code' => ['required', 'string', 'max:50', Rule::unique('devices', 'asset_code')->ignore($deviceId)],
            'serial_number' => ['required', 'string', 'max:100', Rule::unique('devices', 'serial_number')->ignore($deviceId)],
            'device_name' => ['required', 'string', 'max:150'],
            'device_type_id' => ['required', 'integer', Rule::exists('device_types', 'id')],
            'assigned_user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'status_id' => ['required', 'integer', Rule::exists('device_statuses', 'id')],
            'purchase_date' => ['nullable', 'date'],
            'warranty_expiry' => ['nullable', 'date'],
            'last_checked_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function toArray(): array
    {
        return [
            'asset_code' => $this->asset_code,
            'serial_number' => $this->serial_number,
            'device_name' => $this->device_name,
            'device_type_id' => $this->device_type_id,
            'assigned_user_id' => $this->assigned_user_id ?: null,
            'status_id' => $this->status_id,
            'purchase_date' => $this->purchase_date ?: null,
            'warranty_expiry' => $this->warranty_expiry ?: null,
            'last_checked_date' => $this->last_checked_date ?: null,
            'location' => $this->location ?: null,
            'notes' => $this->notes ?: null,
        ];
    }
}
