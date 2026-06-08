<?php

namespace App\Events;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceNotesChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Device $device,
        public ?User $performedBy,
        public ?string $oldNotes,
        public ?string $newNotes,
    ) {}
}
