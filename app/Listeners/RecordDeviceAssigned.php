<?php

namespace App\Listeners;

use App\Events\DeviceAssigned;
use App\Services\DeviceHistoryService;

class RecordDeviceAssigned
{
    public function __construct(
        private readonly DeviceHistoryService $historyService,
    ) {}

    public function handle(DeviceAssigned $event): void
    {
        $this->historyService->recordAssigned(
            $event->device,
            $event->performedBy,
            $event->previousUserId,
            $event->newUserId,
        );
    }
}
