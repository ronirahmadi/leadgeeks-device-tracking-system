<?php

namespace App\Events;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceAssigned
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Device $device,
        public ?User $performedBy,
        public ?int $previousUserId,
        public ?int $newUserId,
    ) {}
}
