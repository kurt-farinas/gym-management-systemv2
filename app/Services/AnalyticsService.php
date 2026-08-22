<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Attendance;
use App\Models\EquipmentMaintenanceLog;
use App\Models\MembershipPayment;
use App\Models\Sale;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Compute single-source revenue: SUM(membership_payments.amount) + SUM(sales.total_amount WHERE status = 'completed')
     */
    public function getRevenueSummary(?string $startDate = null, ?string $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : now()->subDays(30)->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay();

        $membershipRevenue = (float) MembershipPayment::query()
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');

        $posRevenue = (float) Sale::query()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->sum('total_amount');

        $totalRevenue = round($membershipRevenue + $posRevenue, 2);

        return [
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'membership_revenue' => $membershipRevenue,
            'pos_revenue' => $posRevenue,
            'total_revenue' => $totalRevenue,
        ];
    }

    /**
     * Compute attendance statistics, averages, and peak hour distribution
     */
    public function getAttendanceMetrics(?string $startDate = null, ?string $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : now()->subDays(30)->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay();

        $query = Attendance::query()->whereBetween('checked_in_at', [$start, $end]);

        $totalVisits = $query->count();
        $avgDuration = (int) round((float) ($query->whereNotNull('duration_minutes')->avg('duration_minutes') ?? 0));

        // Peak hour calculation
        $hourExpression = DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%H', checked_in_at) AS INTEGER)"
            : 'HOUR(checked_in_at)';

        $hourlyRecords = Attendance::query()
            ->whereBetween('checked_in_at', [$start, $end])
            ->select(DB::raw($hourExpression . ' as hour'), DB::raw('count(*) as count'))
            ->groupBy(DB::raw($hourExpression))
            ->orderByDesc('count')
            ->get();

        $peakHour = $hourlyRecords->first()?->hour ?? 18;

        return [
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'total_visits' => $totalVisits,
            'average_duration_minutes' => $avgDuration,
            'peak_hour' => (int) $peakHour,
            'hourly_distribution' => $hourlyRecords->pluck('count', 'hour')->all(),
        ];
    }

    /**
     * Compute equipment maintenance total expenditures
     */
    public function getMaintenanceExpenses(?string $startDate = null, ?string $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : now()->subDays(30)->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay();

        $totalCost = (float) EquipmentMaintenanceLog::query()
            ->whereBetween('performed_at', [$start, $end])
            ->sum('cost');

        $totalLogs = EquipmentMaintenanceLog::query()
            ->whereBetween('performed_at', [$start, $end])
            ->count();

        return [
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'total_cost' => $totalCost,
            'total_logs' => $totalLogs,
        ];
    }
}
