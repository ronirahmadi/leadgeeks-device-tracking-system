<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;

class DeviceAssignmentResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'device_id' => $this->device_id,
            'assigned_to' => $this->assigned_to,
            'assigned_by' => $this->assigned_by,
            'assigned_date' => $this->assigned_date?->toDateString(),
            'returned_date' => $this->returned_date?->toDateString(),
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'assignment_notes' => $this->assignment_notes,
            'device' => DeviceResource::make($this->whenLoaded('device')),
            'assignee' => UserResource::make($this->whenLoaded('assignee')),
            'assigner' => UserResource::make($this->whenLoaded('assigner')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
