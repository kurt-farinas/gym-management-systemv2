<?php

declare(strict_types=1);

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\TrainerBooking;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $trainer = $request->user();

        $bookings = TrainerBooking::query()
            ->where('trainer_user_id', $trainer->id)
            ->with('client:id,name,email,phone')
            ->orderBy('starts_at')
            ->paginate(15);

        return Inertia::render('Trainer/Bookings/Index', [
            'bookings' => $bookings,
        ]);
    }
}
