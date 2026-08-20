<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(protected AnalyticsService $analyticsService) {}

    public function revenue(Request $request): JsonResponse
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = $this->analyticsService->getRevenueSummary($startDate, $endDate);

        return response()->json($data);
    }

    public function attendance(Request $request): JsonResponse
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = $this->analyticsService->getAttendanceMetrics($startDate, $endDate);

        return response()->json($data);
    }

    public function maintenance(Request $request): JsonResponse
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = $this->analyticsService->getMaintenanceExpenses($startDate, $endDate);

        return response()->json($data);
    }
}
