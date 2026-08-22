<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProgressController extends Controller
{
    public function index(Request $request): Response
    {
        $client = $request->user();

        $workoutLogs = $client->workoutLogs()->latest('performed_at')->take(15)->get();
        $nutritionLogs = $client->nutritionLogs()->latest('consumed_at')->take(15)->get();
        $bodyLogs = $client->bodyProgressLogs()->latest('recorded_date')->take(15)->get();

        return Inertia::render('Client/Progress', [
            'workoutLogs' => $workoutLogs,
            'nutritionLogs' => $nutritionLogs,
            'bodyLogs' => $bodyLogs,
        ]);
    }
}
