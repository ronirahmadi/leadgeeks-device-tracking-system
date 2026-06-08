<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait ValidatesDeviceFilters
{
    /**
     * @return array<string, mixed>
     */
    protected function deviceFilterRules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'device_type_id' => ['sometimes', 'nullable', 'integer', Rule::exists('device_types', 'id')],
            'status_id' => ['sometimes', 'nullable', 'integer', Rule::exists('device_statuses', 'id')],
            'assigned_user_id' => ['sometimes', 'nullable', 'integer', Rule::exists('users', 'id')],
            'assigned' => ['sometimes', 'nullable', 'boolean'],
            'active' => ['sometimes', 'nullable', 'boolean'],
            'in_repair' => ['sometimes', 'nullable', 'boolean'],
            'warranty_expiring' => ['sometimes', 'nullable', 'boolean'],
            'warranty_expired' => ['sometimes', 'nullable', 'boolean'],
            'sort_by' => ['sometimes', 'string', Rule::in([
                'id', 'asset_code', 'device_name', 'last_checked_date',
                'device_type', 'status', 'assigned_user',
            ])],
            'sort_direction' => ['sometimes', 'string', Rule::in(['asc', 'desc'])],
        ];
    }
}
