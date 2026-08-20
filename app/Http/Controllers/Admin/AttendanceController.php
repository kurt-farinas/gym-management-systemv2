<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Attendance::query()->with('user:id,name,email,membership_status');

        if ($request->filled('date')) {
            $query->whereDate('checked_in_at', $request->input('date'));
        }

        $attendances = $query->latest('checked_in_at')
            ->paginate(20)
            ->withQueryString();

        $activeCount = Attendance::whereNull('checked_out_at')
            ->whereDate('checked_in_at', now()->toDateString())
            ->count();

        $todayTotal = Attendance::whereDate('checked_in_at', now()->toDateString())->count();

        return Inertia::render('Admin/Attendance/Index', [
            'attendances' => $attendances,
            'filters' => $request->only(['date']),
            'stats' => [
                'active_in_gym' => $activeCount,
                'today_total' => $todayTotal,
            ],
        ]);
    }
}
