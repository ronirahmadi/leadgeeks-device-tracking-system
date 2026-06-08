<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;

class DeviceMaintenanceResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'device_id' => $this->device_id,
            'issue_description' => $this->issue_description,
            'reported_by' => $this->reported_by,
            'assigned_technician' => $this->assigned_technician,
            'maintenance_status' => $this->maintenance_status?->value,
            'maintenance_status_label' => $this->maintenance_status?->label(),
            'cost' => $this->cost,
            'repair_date' => $this->repair_date?->toDateString(),
            'completion_date' => $this->completion_date?->toDateString(),
            'notes' => $this->notes,
            'device' => DeviceResource::make($this->whenLoaded('device')),
            'reporter' => UserResource::make($this->whenLoaded('reporter')),
            'technician' => UserResource::make($this->whenLoaded('technician')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
