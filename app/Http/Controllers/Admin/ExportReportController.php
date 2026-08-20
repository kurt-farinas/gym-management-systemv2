<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\MembershipPayment;
use App\Models\Sale;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportReportController extends Controller
{
    /**
     * Export POS Sales Log to CSV.
     */
    public function exportSales(Request $request): StreamedResponse
    {
        $fileName = 'boiyets-sales-'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'Invoice Number',
                'Date & Time',
                'Cashier',
                'Customer',
                'Total Amount ($)',
                'Payment Method',
                'Status',
                'Void Reason',
            ]);

            Sale::query()
                ->with(['cashier:id,name', 'customer:id,name'])
                ->latest()
                ->chunk(100, function ($sales) use ($handle) {
                    foreach ($sales as $sale) {
                        fputcsv($handle, [
                            $sale->invoice_number,
                            $sale->created_at?->format('Y-m-d H:i:s'),
                            $sale->cashier?->name ?? 'Staff',
                            $sale->customer?->name ?? 'Walk-in Guest',
                            number_format((float) $sale->total_amount, 2, '.', ''),
                            strtoupper($sale->payment_method),
                            strtoupper($sale->status),
                            $sale->void_reason ?? '—',
                        ]);
                    }
                });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Member Attendance Log to CSV.
     */
    public function exportAttendance(Request $request): StreamedResponse
    {
        $fileName = 'boiyets-attendance-'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'Member ID',
                'Member Name',
                'Email',
                'Check-In Time',
                'Check-Out Time',
                'Session Duration (Mins)',
                'Method',
            ]);

            Attendance::query()
                ->with(['user:id,name,email'])
                ->latest('checked_in_at')
                ->chunk(100, function ($records) use ($handle) {
                    foreach ($records as $record) {
                        fputcsv($handle, [
                            $record->user_id,
                            $record->user?->name ?? 'Unknown',
                            $record->user?->email ?? '—',
                            $record->checked_in_at?->format('Y-m-d H:i:s') ?? $record->checked_in_at,
                            $record->checked_out_at ? ($record->checked_out_at instanceof \DateTimeInterface ? $record->checked_out_at->format('Y-m-d H:i:s') : $record->checked_out_at) : 'Active In Gym',
                            $record->duration_minutes ?? '—',
                            strtoupper($record->check_in_method),
                        ]);
                    }
                });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export Daily Revenue Analytics Breakdown to CSV.
     */
    public function exportRevenue(Request $request): StreamedResponse
    {
        $fileName = 'boiyets-revenue-'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'Date',
                'POS Retail Sales ($)',
                'Membership Dues ($)',
                'Total Gross Revenue ($)',
            ]);

            $posByDay = Sale::where('status', 'completed')
                ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
                ->groupBy('date')
                ->pluck('total', 'date');

            $memByDay = MembershipPayment::selectRaw('DATE(created_at) as date, SUM(amount) as total')
                ->groupBy('date')
                ->pluck('total', 'date');

            $dates = $posByDay->keys()->merge($memByDay->keys())->unique()->sortDesc();

            foreach ($dates as $date) {
                $pos = (float) ($posByDay[$date] ?? 0);
                $mem = (float) ($memByDay[$date] ?? 0);
                $total = $pos + $mem;

                fputcsv($handle, [
                    $date,
                    number_format($pos, 2, '.', ''),
                    number_format($mem, 2, '.', ''),
                    number_format($total, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
