<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Event\Models\Event;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('event.view'), 403);

        $events = Event::query()
            ->orderBy('starts_at')
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($events);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('event.write'), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $event = Event::query()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return $this->success($event, 'Agenda berhasil dibuat.', 201);
    }

    public function rsvp(Request $request, Event $event): JsonResponse
    {
        abort_unless($request->user()?->can('event.view'), 403);

        $validated = $request->validate([
            'rsvp_status' => ['required', 'in:going,maybe,not_going'],
        ]);

        DB::table('event_attendances')->updateOrInsert(
            ['event_id' => $event->id, 'user_id' => $request->user()->id],
            [
                'id' => (string) Str::uuid7(),
                'rsvp_status' => $validated['rsvp_status'],
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );

        return $this->success(message: 'RSVP berhasil disimpan.');
    }
}
