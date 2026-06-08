<?php

namespace App\Listeners;

use App\Events\DeviceUnassigned;
use App\Services\DeviceHistoryService;

class RecordDeviceUnassigned
{
    public function __construct(
        private readonly DeviceHistoryService $historyService,
    ) {}

    public function handle(DeviceUnassigned $event): void
    {
        $this->historyService->recordUnassigned(
            $event->device,
            $event->performedBy,
            $event->previousUserId,
        );
    }
}
