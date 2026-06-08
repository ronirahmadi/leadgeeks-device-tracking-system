<?php

namespace App\Http\Requests\Api\V1\Device;

use App\Http\Requests\Api\ApiFormRequest;
use Illuminate\Validation\Rule;

class StoreDeviceRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'asset_code' => ['required', 'string', 'max:50', Rule::unique('devices', 'asset_code')],
            'serial_number' => ['required', 'string', 'max:100', Rule::unique('devices', 'serial_number')],
            'device_name' => ['required', 'string', 'max:150'],
            'device_type_id' => ['required', 'integer', Rule::exists('device_types', 'id')],
            'assigned_user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'status_id' => ['required', 'integer', Rule::exists('device_statuses', 'id')],
            'purchase_date' => ['nullable', 'date'],
            'warranty_expiry' => ['nullable', 'date', 'after_or_equal:purchase_date'],
            'last_checked_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
