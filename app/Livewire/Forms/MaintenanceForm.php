<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class MaintenanceForm extends Form
{
    #[Validate('required|exists:devices,id')]
    public ?int $device_id = null;

    #[Validate('required|string|max:5000')]
    public string $issue_description = '';

    #[Validate('nullable|exists:users,id')]
    public ?int $assigned_technician = null;

    #[Validate('nullable|numeric|min:0')]
    public ?string $cost = null;

    #[Validate('nullable|date')]
    public ?string $repair_date = null;

    #[Validate('nullable|string|max:5000')]
    public ?string $notes = null;

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'device_id' => $this->device_id,
            'issue_description' => $this->issue_description,
            'assigned_technician' => $this->assigned_technician,
            'cost' => $this->cost,
            'repair_date' => $this->repair_date,
            'notes' => $this->notes,
        ], fn ($v) => $v !== null && $v !== '');
    }
}
