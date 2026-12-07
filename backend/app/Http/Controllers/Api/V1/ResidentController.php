<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Resident\Models\Resident;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('resident.view'), 403);

        $residents = Resident::query()
            ->when($request->filled('search'), function ($q) use ($request): void {
                $search = (string) $request->string('search');
                $q->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($residents);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('resident.write'), 403);

        $validated = $request->validate([
            'household_id' => ['nullable', 'uuid', 'exists:households,id'],
            'nik' => ['required', 'digits:16'],
            'name' => ['required', 'string', 'max:255'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['required', 'in:L,P'],
            'religion' => ['nullable', 'string', 'max:30'],
            'marital_status' => ['nullable', 'string', 'max:30'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'residence_status' => ['nullable', 'in:tetap,kontrak,kos'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $nikHash = Resident::hashNik($validated['nik']);
        if (Resident::query()->where('nik_hash', $nikHash)->exists()) {
            return $this->error('NIK sudah terdaftar di RT ini.', 422);
        }

        $resident = Resident::query()->create([
            'household_id' => $validated['household_id'] ?? null,
            'nik_enc' => $validated['nik'],
            'nik_hash' => $nikHash,
            'name' => $validated['name'],
            'birth_place' => $validated['birth_place'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'gender' => $validated['gender'],
            'religion' => $validated['religion'] ?? null,
            'marital_status' => $validated['marital_status'] ?? null,
            'occupation' => $validated['occupation'] ?? null,
            'residence_status' => $validated['residence_status'] ?? 'tetap',
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
        ]);

        return $this->success([
            'id' => $resident->id,
            'name' => $resident->name,
            'masked_nik' => $resident->maskedNik(),
            'gender' => $resident->gender,
        ], 'Data warga berhasil ditambahkan.', 201);
    }

    public function show(Request $request, Resident $resident): JsonResponse
    {
        abort_unless($request->user()?->can('resident.view'), 403);

        return $this->success([
            'id' => $resident->id,
            'household_id' => $resident->household_id,
            'name' => $resident->name,
            'masked_nik' => $resident->maskedNik(),
            'birth_place' => $resident->birth_place,
            'birth_date' => $resident->birth_date?->toDateString(),
            'gender' => $resident->gender,
            'residence_status' => $resident->residence_status,
            'is_active' => $resident->is_active,
        ]);
    }
}
