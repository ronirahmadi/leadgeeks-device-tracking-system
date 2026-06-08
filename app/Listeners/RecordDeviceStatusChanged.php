<?php

namespace App\Listeners;

use App\Events\DeviceStatusChanged;
use App\Services\DeviceHistoryService;

class RecordDeviceStatusChanged
{
    public function __construct(
        private readonly DeviceHistoryService $historyService,
    ) {}

    public function handle(DeviceStatusChanged $event): void
    {
        $this->historyService->recordStatusChanged(
            $event->device,
            $event->performedBy,
            $event->previousStatusId,
            $event->newStatusId,
        );
    }
}
