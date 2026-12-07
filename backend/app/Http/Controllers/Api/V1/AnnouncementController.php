<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Announcement\Models\Announcement;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('announcement.view'), 403);

        $announcements = Announcement::query()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($announcements);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('announcement.write'), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'is_pinned' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $announcement = Announcement::query()->create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'is_pinned' => $validated['is_pinned'] ?? false,
            'published_at' => $validated['published_at'] ?? now(),
            'created_by' => $request->user()->id,
        ]);

        return $this->success($announcement, 'Pengumuman berhasil dipublikasikan.', 201);
    }
}
