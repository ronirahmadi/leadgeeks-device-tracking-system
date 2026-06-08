<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;

class DashboardResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'total_devices' => $this->resource['total_devices'],
            'assigned_devices' => $this->resource['assigned_devices'],
            'unassigned_devices' => $this->resource['unassigned_devices'],
            'in_repair_devices' => $this->resource['in_repair_devices'],
            'warranty_expiring_devices' => $this->resource['warranty_expiring_devices'],
            'warranty_expired_devices' => $this->resource['warranty_expired_devices'],
            'role' => $this->resource['role'],
            'devices_by_status' => $this->resource['devices_by_status'] ?? null,
            'devices_by_type' => $this->resource['devices_by_type'] ?? null,
            'recent_devices' => $this->resource['recent_devices'] ?? null,
        ];
    }
}
