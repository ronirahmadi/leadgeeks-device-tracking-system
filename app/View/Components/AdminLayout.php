<?php

namespace App\View\Components;

use App\Services\Navigation\NavigationService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminLayout extends Component
{
    /** @param  list<array{label: string, url?: string}>|null  $breadcrumbs */
    public function __construct(
        public ?string $title = null,
        public ?array $breadcrumbs = null,
    ) {}

    public function render(): View
    {
        return view('layouts.admin', [
            'navigation' => app(NavigationService::class)->forUser(auth()->user()),
            'warrantyAlertCount' => auth()->user()?->can('devices.view')
                ? app(\App\Services\WarrantyService::class)->expiringSoonCount(auth()->user())
                : 0,
        ]);
    }
}
