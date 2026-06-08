<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class DepartmentForm extends Form
{
    #[Validate('required|string|max:120')]
    public string $name = '';

    #[Validate('nullable|string|max:2000')]
    public ?string $description = null;

    #[Validate('nullable|exists:users,id')]
    public ?int $manager_id = null;

    public bool $is_active = true;

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'manager_id' => $this->manager_id,
            'is_active' => $this->is_active,
        ];
    }
}
