<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    public function __construct(protected AnalyticsService $analyticsService) {}

    public function index(Request $request): Response
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $revenue = $this->analyticsService->getRevenueSummary($startDate, $endDate);
        $attendance = $this->analyticsService->getAttendanceMetrics($startDate, $endDate);
        $maintenance = $this->analyticsService->getMaintenanceExpenses($startDate, $endDate);

        return Inertia::render('Admin/Analytics/Index', [
            'revenue' => $revenue,
            'attendance' => $attendance,
            'maintenance' => $maintenance,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }
}
