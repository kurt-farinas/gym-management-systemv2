<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrainerBooking;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class TrainerBookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', TrainerBooking::class);

        $validated = $request->validate([
            'trainer_user_id' => ['required', 'exists:users,id'],
            'client_user_id' => ['nullable', 'exists:users,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'session_type' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $clientId = $validated['client_user_id'] ?? ($user->isClient() ? $user->id : null);
        $trainerId = (int) $validated['trainer_user_id'];
        $startsAt = $validated['starts_at'];
        $endsAt = $validated['ends_at'];

        if (! $clientId) {
            throw ValidationException::withMessages(['client_user_id' => 'Client ID is required.']);
        }

        // 1. Check Trainer Overlap (trainer cannot be double-booked)
        $trainerOverlap = TrainerBooking::query()
            ->where('trainer_user_id', $trainerId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($startsAt, $endsAt) {
                $q->where('starts_at', '<', $endsAt)
                    ->where('ends_at', '>', $startsAt);
            })
            ->exists();

        if ($trainerOverlap) {
            throw ValidationException::withMessages([
                'starts_at' => 'The selected trainer is already booked for this time slot.',
            ]);
        }

        // 2. Check Client Overlap (client cannot book two trainers at same time)
        $clientOverlap = TrainerBooking::query()
            ->where('client_user_id', $clientId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($startsAt, $endsAt) {
                $q->where('starts_at', '<', $endsAt)
                    ->where('ends_at', '>', $startsAt);
            })
            ->exists();

        if ($clientOverlap) {
            throw ValidationException::withMessages([
                'starts_at' => 'You already have another booking during this time slot.',
            ]);
        }

        $booking = TrainerBooking::create([
            'trainer_user_id' => $trainerId,
            'client_user_id' => $clientId,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => 'pending',
            'session_type' => $validated['session_type'] ?? 'personal_training',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json($booking->load(['trainer:id,name', 'client:id,name']), 201);
    }

    public function availability(Request $request, User $trainer): JsonResponse
    {
        $date = $request->input('date', now()->toDateString());
        $startOfDay = Carbon::parse($date)->startOfDay();
        $endOfDay = Carbon::parse($date)->endOfDay();

        $busySlots = TrainerBooking::query()
            ->where('trainer_user_id', $trainer->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereBetween('starts_at', [$startOfDay, $endOfDay])
            ->get(['id', 'starts_at', 'ends_at', 'status'])
            ->map(fn ($b) => [
                'id' => $b->id,
                'starts_at' => $b->starts_at->toDateTimeString(),
                'ends_at' => $b->ends_at->toDateTimeString(),
                'status' => $b->status,
            ]);

        return response()->json([
            'trainer_id' => $trainer->id,
            'trainer_name' => $trainer->name,
            'date' => $date,
            'busy_slots' => $busySlots,
        ]);
    }
}
