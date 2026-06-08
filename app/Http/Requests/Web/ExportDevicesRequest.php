<?php

namespace App\Http\Requests\Web;

use App\Http\Requests\Concerns\ValidatesDeviceFilters;
use Illuminate\Foundation\Http\FormRequest;

class ExportDevicesRequest extends FormRequest
{
    use ValidatesDeviceFilters;

    public function authorize(): bool
    {
        return $this->user()?->can('export', \App\Models\Device::class) ?? false;
    }

    public function rules(): array
    {
        return $this->deviceFilterRules();
    }

    /**
     * @return array<string, mixed>
     */
    public function filterPayload(): array
    {
        $validated = $this->validated();

        if ($this->filled('assigned') && ! is_bool($validated['assigned'] ?? null)) {
            $validated['assigned'] = match ($this->input('assigned')) {
                'yes', '1', 'true' => true,
                'no', '0', 'false' => false,
                default => null,
            };
        }

        return $validated;
    }
}
