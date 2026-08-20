<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MembershipController extends Controller
{
    public function renew(Request $request, User $client): JsonResponse
    {
        $request->validate([
            'plan_type' => ['required', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:0'],
            'months' => ['required', 'integer', 'min:1', 'max:36'],
            'notes' => ['nullable', 'string'],
        ]);

        $months = (int) $request->input('months');
        $planType = $request->input('plan_type');
        $amount = $request->input('amount');
        $receiver = $request->user();

        $payment = DB::transaction(function () use ($client, $months, $planType, $amount, $request, $receiver) {
            // Renewal logic: extends from current expiry if active and in future, or from today if expired/none
            if ($client->membership_status === 'active' && $client->membership_expires_at && Carbon::parse($client->membership_expires_at)->isFuture()) {
                $startDate = Carbon::parse($client->membership_expires_at);
                $newExpiresAt = (clone $startDate)->addMonths($months);
            } else {
                $startDate = now()->startOfDay();
                $newExpiresAt = now()->startOfDay()->addMonths($months);
            }

            $client->update([
                'membership_status' => 'active',
                'membership_type' => $planType,
                'membership_expires_at' => $newExpiresAt->toDateString(),
            ]);

            $invoiceNumber = 'INV-MEM-'.Str::upper(Str::random(6)).'-'.time();

            return MembershipPayment::create([
                'user_id' => $client->id,
                'amount' => $amount,
                'payment_method' => 'cash',
                'plan_type' => $planType,
                'start_date' => $startDate->toDateString(),
                'end_date' => $newExpiresAt->toDateString(),
                'invoice_number' => $invoiceNumber,
                'received_by_user_id' => $receiver?->id,
                'notes' => $request->input('notes'),
            ]);
        });

        return response()->json([
            'message' => 'Membership renewed successfully.',
            'payment' => $payment,
            'client' => $client->fresh(),
        ]);
    }
}
