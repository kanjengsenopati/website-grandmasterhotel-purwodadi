<?php

namespace App\Http\Controllers;

use App\Services\VisitorTrackingService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VisitTrackingController extends Controller
{
    public function store(Request $request, VisitorTrackingService $trackingService): Response
    {
        $validated = $request->validate([
            'path' => ['required', 'string', 'max:255', 'starts_with:/'],
            'sw' => ['required', 'integer', 'min:100', 'max:10000'],
            'sh' => ['required', 'integer', 'min:100', 'max:10000'],
        ]);

        try {
            $trackingService->recordHumanVisit($request, $validated['path']);
        } catch (\Throwable) {
            // Jangan sampai error pencatatan analitik mengganggu halaman publik
        }

        return response()->noContent();
    }
}
