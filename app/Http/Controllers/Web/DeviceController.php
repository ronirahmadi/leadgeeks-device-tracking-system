<?php

namespace App\Http\Controllers\Web;

use App\Models\Device;
use App\Services\Authorization\AuthorizationService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DeviceController extends WebController
{
    public function __construct(private readonly AuthorizationService $authorization)
    {
    }

    public function index(): Response
    {
        Gate::authorize('viewAny', Device::class);

        $this->authorization->devicesForUser(auth()->user())->exists();

        return response()->noContent();
    }

    public function show(Device $device): Response
    {
        Gate::authorize('view', $device);

        return response()->noContent();
    }
}
