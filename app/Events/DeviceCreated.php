<?php

namespace App\Events;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Device $device,
        public ?User $performedBy = null,
    ) {}
}
