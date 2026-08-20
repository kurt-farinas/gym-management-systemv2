<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FacilityController extends Controller
{
    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', Facility::class);

        $facilities = Facility::latest()->get();

        return response()->json($facilities);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Facility::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:open,closed,maintenance'],
        ]);

        $facility = Facility::create($validated);

        return response()->json($facility, 201);
    }

    public function show(Facility $facility): JsonResponse
    {
        Gate::authorize('view', $facility);

        return response()->json($facility);
    }

    public function update(Request $request, Facility $facility): JsonResponse
    {
        Gate::authorize('update', $facility);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:open,closed,maintenance'],
        ]);

        $facility->update($validated);

        return response()->json($facility);
    }

    public function destroy(Facility $facility): JsonResponse
    {
        Gate::authorize('delete', $facility);

        $facility->delete();

        return response()->json(['message' => 'Facility deleted successfully.']);
    }
}
