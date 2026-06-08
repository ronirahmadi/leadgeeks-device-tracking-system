<?php

namespace App\Http\Requests\Api\V1\Device;

use App\Http\Requests\Api\ApiFormRequest;
use Illuminate\Validation\Rule;

class UpdateDeviceRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $deviceId = $this->route('device')?->id ?? $this->route('device');

        return [
            'asset_code' => ['sometimes', 'string', 'max:50', Rule::unique('devices', 'asset_code')->ignore($deviceId)],
            'serial_number' => ['sometimes', 'string', 'max:100', Rule::unique('devices', 'serial_number')->ignore($deviceId)],
            'device_name' => ['sometimes', 'string', 'max:150'],
            'device_type_id' => ['sometimes', 'integer', Rule::exists('device_types', 'id')],
            'assigned_user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'status_id' => ['sometimes', 'integer', Rule::exists('device_statuses', 'id')],
            'purchase_date' => ['nullable', 'date'],
            'warranty_expiry' => ['nullable', 'date'],
            'last_checked_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
