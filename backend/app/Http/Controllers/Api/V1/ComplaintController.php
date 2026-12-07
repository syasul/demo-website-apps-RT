<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Complaint\Models\Complaint;
use App\Domain\Complaint\Models\ComplaintComment;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('complaint.view'), 403);

        $complaints = Complaint::query()
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($complaints);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('complaint.create'), 403);

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'priority' => ['nullable', 'in:low,medium,high'],
        ]);

        $complaint = Complaint::query()->create([
            'reported_by' => $request->user()->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'] ?? null,
            'priority' => $validated['priority'] ?? 'medium',
            'status' => 'open',
        ]);

        return $this->success($complaint, 'Pengaduan berhasil dikirim.', 201);
    }

    public function updateStatus(Request $request, Complaint $complaint): JsonResponse
    {
        abort_unless($request->user()?->can('complaint.manage'), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,rejected'],
        ]);

        $complaint->update(['status' => $validated['status']]);

        return $this->success($complaint, 'Status pengaduan diperbarui.');
    }

    public function addComment(Request $request, Complaint $complaint): JsonResponse
    {
        abort_unless($request->user()?->can('complaint.view'), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $comment = ComplaintComment::query()->create([
            'complaint_id' => $complaint->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return $this->success($comment, 'Tanggapan ditambahkan.', 201);
    }
}
