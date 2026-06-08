<?php

namespace App\Events;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceStatusChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Device $device,
        public ?User $performedBy,
        public ?int $previousStatusId,
        public ?int $newStatusId,
    ) {}
}
