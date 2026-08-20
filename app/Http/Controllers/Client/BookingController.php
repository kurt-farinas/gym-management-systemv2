<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\TrainerBooking;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    /**
     * Display member's coaching bookings and availability calendar.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Load client's bookings
        $bookings = TrainerBooking::query()
            ->where('client_user_id', $user->id)
            ->with('trainer:id,name,email,specialization')
            ->latest('starts_at')
            ->get();

        // Load assigned trainer or active trainers
        $assignedTrainer = $user->assignedTrainer;
        $availableTrainers = User::query()
            ->where('role', 'trainer')
            ->where('status', 'active')
            ->get(['id', 'name', 'email', 'specialization', 'bio']);

        return Inertia::render('Client/Bookings', [
            'bookings' => $bookings,
            'assignedTrainer' => $assignedTrainer,
            'availableTrainers' => $availableTrainers,
        ]);
    }
}
