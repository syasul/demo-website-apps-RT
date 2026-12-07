<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Guest\Models\Guest;
use App\Domain\Patrol\Models\PatrolSchedule;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SecurityController extends Controller
{
    use ApiResponse;

    public function guests(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('security.view') || $request->user()?->can('letter.request'), 403);

        $guests = Guest::query()
            ->latest('arrived_at')
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($guests);
    }

    public function storeGuest(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('security.manage') || $request->user()?->can('letter.request'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'purpose' => ['required', 'string', 'max:255'],
            'host_address' => ['required', 'string', 'max:255'],
            'arrived_at' => ['nullable', 'date'],
            'expected_leave_at' => ['nullable', 'date'],
        ]);

        $guest = Guest::query()->create([
            'reported_by' => $request->user()->id,
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'purpose' => $validated['purpose'],
            'host_address' => $validated['host_address'],
            'arrived_at' => $validated['arrived_at'] ?? now(),
            'expected_leave_at' => $validated['expected_leave_at'] ?? null,
            'qr_token' => hash('sha256', (string) Str::uuid7()),
        ]);

        return $this->success($guest, 'Tamu berhasil dicatat.', 201);
    }

    public function patrolSchedules(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('security.view') || $request->user()?->can('letter.request'), 403);

        $schedules = PatrolSchedule::query()
            ->orderBy('patrol_date')
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($schedules);
    }

    public function storePatrolSchedule(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('security.manage'), 403);

        $validated = $request->validate([
            'patrol_date' => ['required', 'date'],
            'shift' => ['nullable', 'string', 'max:30'],
            'assigned_user_id' => ['required', 'uuid', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $schedule = PatrolSchedule::query()->create([
            'patrol_date' => $validated['patrol_date'],
            'shift' => $validated['shift'] ?? 'malam',
            'assigned_user_id' => $validated['assigned_user_id'],
            'status' => 'scheduled',
            'notes' => $validated['notes'] ?? null,
        ]);

        return $this->success($schedule, 'Jadwal ronda dibuat.', 201);
    }

    public function swapPatrol(Request $request, PatrolSchedule $patrolSchedule): JsonResponse
    {
        abort_unless($request->user()?->can('security.manage') || $patrolSchedule->assigned_user_id === $request->user()?->id, 403);

        $validated = $request->validate([
            'replacement_user_id' => ['required', 'uuid', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $patrolSchedule->update([
            'assigned_user_id' => $validated['replacement_user_id'],
            'status' => 'swapped',
            'notes' => $validated['notes'] ?? $patrolSchedule->notes,
        ]);

        return $this->success($patrolSchedule, 'Jadwal ronda berhasil ditukar.');
    }
}
