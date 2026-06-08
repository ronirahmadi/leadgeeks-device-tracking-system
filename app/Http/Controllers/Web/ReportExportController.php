<?php

namespace App\Http\Controllers\Web;

use App\Services\ReportExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportExportController extends WebController
{
    public function assignments(Request $request, ReportExportService $exports): BinaryFileResponse
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        abort_unless($request->user()?->can('reports.export'), 403);

        return $exports->assignments($request->input('from'), $request->input('to'));
    }

    public function maintenance(Request $request, ReportExportService $exports): BinaryFileResponse
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        abort_unless($request->user()?->can('reports.export'), 403);

        return $exports->maintenance($request->input('from'), $request->input('to'));
    }
}
