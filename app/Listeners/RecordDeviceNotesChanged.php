<?php

namespace App\Listeners;

use App\Events\DeviceNotesChanged;
use App\Services\DeviceHistoryService;

class RecordDeviceNotesChanged
{
    public function __construct(
        private readonly DeviceHistoryService $historyService,
    ) {}

    public function handle(DeviceNotesChanged $event): void
    {
        $this->historyService->recordNotesChanged(
            $event->device,
            $event->performedBy,
            $event->oldNotes,
            $event->newNotes,
        );
    }
}
