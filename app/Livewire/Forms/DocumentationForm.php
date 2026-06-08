<?php

namespace App\Livewire\Forms;

use App\Enums\DocumentationStatus;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DocumentationForm extends Form
{
    #[Validate('required|exists:documentation_categories,id')]
    public ?int $category_id = null;

    #[Validate('required|string|max:200')]
    public string $title = '';

    #[Validate('nullable|string|max:500')]
    public ?string $excerpt = null;

    #[Validate('required|string')]
    public string $content = '';

    #[Validate('required|string')]
    public string $status = 'draft';

    /** @var list<int> */
    public array $role_ids = [];

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:documentation_categories,id',
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'status' => ['required', Rule::enum(DocumentationStatus::class)],
            'role_ids' => 'array',
            'role_ids.*' => 'exists:roles,id',
        ];
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'category_id' => $this->category_id,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'status' => $this->status,
            'role_ids' => $this->role_ids,
        ];
    }
}
