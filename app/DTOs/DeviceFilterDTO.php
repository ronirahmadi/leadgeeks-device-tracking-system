<?php

namespace App\DTOs;

class DeviceFilterDTO extends BaseDTO
{
    public function __construct(
        public readonly ?string $search = null,
        public readonly ?int $deviceTypeId = null,
        public readonly ?int $statusId = null,
        public readonly ?int $assignedUserId = null,
        public readonly ?bool $assigned = null,
        public readonly ?bool $active = null,
        public readonly ?bool $inRepair = null,
        public readonly ?bool $warrantyExpiring = null,
        public readonly ?bool $warrantyExpired = null,
        public readonly ?bool $onlyTrashed = null,
        public readonly string $sortBy = 'id',
        public readonly string $sortDirection = 'desc',
        public readonly int $perPage = 15,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            search: $data['search'] ?? null,
            deviceTypeId: isset($data['device_type_id']) ? (int) $data['device_type_id'] : null,
            statusId: isset($data['status_id']) ? (int) $data['status_id'] : null,
            assignedUserId: isset($data['assigned_user_id']) ? (int) $data['assigned_user_id'] : null,
            assigned: array_key_exists('assigned', $data) ? filter_var($data['assigned'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null,
            active: array_key_exists('active', $data) ? filter_var($data['active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null,
            inRepair: array_key_exists('in_repair', $data) ? filter_var($data['in_repair'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null,
            warrantyExpiring: array_key_exists('warranty_expiring', $data) ? filter_var($data['warranty_expiring'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null,
            warrantyExpired: array_key_exists('warranty_expired', $data) ? filter_var($data['warranty_expired'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null,
            onlyTrashed: array_key_exists('only_trashed', $data) ? filter_var($data['only_trashed'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null,
            sortBy: $data['sort_by'] ?? 'id',
            sortDirection: $data['sort_direction'] ?? 'desc',
            perPage: (int) ($data['per_page'] ?? 15),
        );
    }
}
