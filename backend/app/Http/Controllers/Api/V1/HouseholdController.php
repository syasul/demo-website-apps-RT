<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Resident\Models\Household;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HouseholdController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('resident.view'), 403);

        $households = Household::query()
            ->withCount('residents')
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($households);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('resident.write'), 403);

        $validated = $request->validate([
            'kk_number' => ['required', 'digits:16'],
            'address' => ['required', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
        ]);

        $kkHash = Household::hashKk($validated['kk_number']);
        if (Household::query()->where('kk_hash', $kkHash)->exists()) {
            return $this->error('Nomor KK sudah terdaftar di RT ini.', 422);
        }

        $household = Household::query()->create([
            'kk_number_enc' => $validated['kk_number'],
            'kk_hash' => $kkHash,
            'address' => $validated['address'],
            'rt' => $validated['rt'] ?? null,
            'rw' => $validated['rw'] ?? null,
            'status' => 'active',
        ]);

        return $this->success($household, 'Kartu Keluarga berhasil ditambahkan.', 201);
    }

    public function show(Request $request, Household $household): JsonResponse
    {
        abort_unless($request->user()?->can('resident.view'), 403);

        $household->load('residents');

        return $this->success($household);
    }
}
