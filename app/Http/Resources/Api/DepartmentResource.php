<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;

class DepartmentResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'manager_id' => $this->manager_id,
            'is_active' => $this->is_active,
            'employees_count' => $this->whenCounted('employees'),
            'manager' => UserResource::make($this->whenLoaded('manager')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
