<?php

namespace App\Http\Controllers\Web;

use App\Models\DeviceHistory;
use App\Services\Authorization\AuthorizationService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DeviceHistoryController extends WebController
{
    public function __construct(private readonly AuthorizationService $authorization)
    {
    }

    public function index(): Response
    {
        Gate::authorize('viewAny', DeviceHistory::class);

        $this->authorization->deviceHistoriesForUser(auth()->user())->exists();

        return response()->noContent();
    }

    public function show(DeviceHistory $deviceHistory): Response
    {
        Gate::authorize('view', $deviceHistory);

        return response()->noContent();
    }
}
