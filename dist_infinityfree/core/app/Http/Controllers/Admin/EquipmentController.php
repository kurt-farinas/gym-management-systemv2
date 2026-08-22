<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EquipmentController extends Controller
{
    public function index(Request $request): Response
    {
        $equipment = Equipment::query()
            ->with(['maintenanceLogs' => fn ($q) => $q->latest()->take(3)])
            ->latest()
            ->paginate(15);

        return Inertia::render('Admin/Equipment/Index', [
            'equipment' => $equipment,
        ]);
    }
}
