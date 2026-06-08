<?php

namespace App\Http\Controllers\Web;

use App\DTOs\DeviceFilterDTO;
use App\Http\Requests\Web\ExportDevicesRequest;
use App\Services\DeviceExportService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DeviceExportController extends WebController
{
    public function __construct(
        private readonly DeviceExportService $exportService,
    ) {}

    public function __invoke(ExportDevicesRequest $request): BinaryFileResponse|RedirectResponse
    {
        $filters = DeviceFilterDTO::fromArray($request->filterPayload());
        $user = $request->user();

        if ($this->exportService->count($filters, $user) === 0) {
            return back()->with('status', 'No devices match the current filters to export.');
        }

        return $this->exportService->download($filters, $user);
    }
}
