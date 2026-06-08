<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;

class DeviceResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asset_code' => $this->asset_code,
            'serial_number' => $this->serial_number,
            'device_name' => $this->device_name,
            'display_label' => $this->display_label,
            'device_type_id' => $this->device_type_id,
            'assigned_user_id' => $this->assigned_user_id,
            'status_id' => $this->status_id,
            'purchase_date' => $this->purchase_date?->toDateString(),
            'warranty_expiry' => $this->warranty_expiry?->toDateString(),
            'last_checked_date' => $this->last_checked_date?->toDateString(),
            'location' => $this->location,
            'notes' => $this->notes,
            'is_assigned' => $this->is_assigned,
            'is_warranty_expired' => $this->is_warranty_expired,
            'is_warranty_expiring_soon' => $this->is_warranty_expiring_soon,
            'warranty_days_remaining' => $this->warranty_days_remaining,
            'device_type' => DeviceTypeResource::make($this->whenLoaded('deviceType')),
            'status' => DeviceStatusResource::make($this->whenLoaded('status')),
            'assigned_user' => UserResource::make($this->whenLoaded('assignedUser')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
