<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentMaintenanceLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EquipmentController extends Controller
{
    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', Equipment::class);

        $equipment = Equipment::with('maintenanceLogs')->latest()->get();

        return response()->json($equipment);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Equipment::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100', 'unique:equipment,serial_number'],
            'status' => ['required', 'in:operational,under_maintenance,out_of_order'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'warranty_expires_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $equipment = Equipment::create($validated);

        return response()->json($equipment, 201);
    }

    public function show(Equipment $equipment): JsonResponse
    {
        Gate::authorize('view', $equipment);

        return response()->json($equipment->load('maintenanceLogs'));
    }

    public function update(Request $request, Equipment $equipment): JsonResponse
    {
        Gate::authorize('update', $equipment);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100', 'unique:equipment,serial_number,'.$equipment->id],
            'status' => ['required', 'in:operational,under_maintenance,out_of_order'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'warranty_expires_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $equipment->update($validated);

        return response()->json($equipment);
    }

    public function destroy(Equipment $equipment): JsonResponse
    {
        Gate::authorize('delete', $equipment);

        $equipment->delete();

        return response()->json(['message' => 'Equipment deleted successfully.']);
    }

    public function storeMaintenance(Request $request, Equipment $equipment): JsonResponse
    {
        Gate::authorize('update', $equipment);

        $validated = $request->validate([
            'maintenance_type' => ['required', 'in:routine,repair,inspection,emergency'],
            'description' => ['required', 'string'],
            'cost' => ['required', 'numeric', 'min:0'],
            'performed_by_user_id' => ['nullable', 'exists:users,id'],
            'performed_at' => ['required', 'date'],
            'equipment_status' => ['nullable', 'in:operational,under_maintenance,out_of_order'],
        ]);

        $equipmentStatus = $validated['equipment_status'] ?? null;
        unset($validated['equipment_status']);

        $validated['equipment_id'] = $equipment->id;
        $log = EquipmentMaintenanceLog::create($validated);

        if ($equipmentStatus) {
            $equipment->update(['status' => $equipmentStatus]);
        }

        return response()->json([
            'message' => 'Maintenance log recorded.',
            'log' => $log,
            'equipment' => $equipment->fresh(),
        ], 201);
    }
}
