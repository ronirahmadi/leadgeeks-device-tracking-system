<?php

namespace App\Listeners;

use App\Events\DeviceCreated;
use App\Services\DeviceHistoryService;

class RecordDeviceCreated
{
    public function __construct(
        private readonly DeviceHistoryService $historyService,
    ) {}

    public function handle(DeviceCreated $event): void
    {
        $this->historyService->recordCreated($event->device, $event->performedBy);
    }
}
