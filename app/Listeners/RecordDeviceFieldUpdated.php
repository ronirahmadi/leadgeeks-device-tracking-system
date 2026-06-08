<?php

namespace App\Listeners;

use App\Events\DeviceFieldUpdated;
use App\Services\DeviceHistoryService;

class RecordDeviceFieldUpdated
{
    public function __construct(
        private readonly DeviceHistoryService $historyService,
    ) {}

    public function handle(DeviceFieldUpdated $event): void
    {
        $this->historyService->recordFieldUpdated(
            $event->device,
            $event->performedBy,
            $event->field,
            $event->oldValue,
            $event->newValue,
        );
    }
}
