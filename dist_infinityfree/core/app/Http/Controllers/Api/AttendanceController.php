<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function scan(Request $request): JsonResponse
    {
        $request->validate([
            'qr_code_token' => ['required', 'string', 'size:64'],
        ]);

        $token = $request->input('qr_code_token');

        // Documented rule: 64-character unguessable token lookup
        $user = User::where('qr_code_token', $token)->firstOrFail();

        // Validate membership status
        if ($user->membership_status !== 'active' || ($user->membership_expires_at && $user->membership_expires_at->isPast())) {
            return response()->json([
                'message' => 'Membership is expired or inactive.',
            ], 422);
        }

        $latestAttendance = Attendance::where('user_id', $user->id)
            ->latest('checked_in_at')
            ->first();

        // If there is an open check-in session
        if ($latestAttendance && $latestAttendance->checked_out_at === null) {
            $checkedInTimestamp = $latestAttendance->checked_in_at->getTimestamp();
            $nowTimestamp = now()->getTimestamp();
            $diffInSeconds = $nowTimestamp - $checkedInTimestamp;

            // 5-minute cooldown: scan within 5 minutes returns "already checked in", does not check out
            if ($diffInSeconds < 300) {
                return response()->json([
                    'status' => 'already_checked_in',
                    'message' => 'Already checked in. Please wait before scanning again.',
                    'user_id' => $user->id,
                ]);
            }

            // Scan after 5 minutes: check out and calculate duration
            $durationMinutes = (int) max(1, round($diffInSeconds / 60));
            $latestAttendance->update([
                'checked_out_at' => now(),
                'duration_minutes' => $durationMinutes,
            ]);

            return response()->json([
                'status' => 'checked_out',
                'user_id' => $user->id,
                'duration_minutes' => $durationMinutes,
            ]);
        }

        // Subsequent scan creates a new check-in
        $attendance = Attendance::create([
            'user_id' => $user->id,
            'checked_in_at' => now(),
            'check_in_method' => 'qr',
        ]);

        return response()->json([
            'status' => 'checked_in',
            'user_id' => $user->id,
            'checked_in_at' => $attendance->checked_in_at->toDateTimeString(),
        ]);
    }
}
