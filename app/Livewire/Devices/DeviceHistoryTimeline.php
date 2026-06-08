<?php

namespace App\Livewire\Devices;

use App\Models\Device;
use App\Services\DeviceHistoryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DeviceHistoryTimeline extends Component
{
    public Device $device;

    public int $perPage = 10;

    public function mount(Device $device): void
    {
        $this->device = $device;
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }

    public function render(DeviceHistoryService $historyService): View
    {
        /** @var LengthAwarePaginator $histories */
        $histories = $historyService->timelineForDevice(
            $this->device,
            auth()->user(),
            $this->perPage,
        );

        return view('livewire.devices.device-history-timeline', [
            'histories' => $histories,
            'hasMore' => $histories->hasMorePages(),
        ]);
    }
}
