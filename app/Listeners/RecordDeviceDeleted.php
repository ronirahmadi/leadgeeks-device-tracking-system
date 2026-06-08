<?php

namespace App\Listeners;

use App\Events\DeviceDeleted;
use App\Services\DeviceHistoryService;

class RecordDeviceDeleted
{
    public function __construct(
        private readonly DeviceHistoryService $historyService,
    ) {}

    public function handle(DeviceDeleted $event): void
    {
        $this->historyService->recordDeleted($event->device, $event->performedBy);
    }
}
