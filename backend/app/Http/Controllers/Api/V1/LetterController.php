<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Letter\Actions\GenerateLetterNumber;
use App\Domain\Letter\Models\LetterApproval;
use App\Domain\Letter\Models\LetterRequest;
use App\Domain\Letter\Models\LetterType;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LetterController extends Controller
{
    use ApiResponse;

    public function types(Request $request): JsonResponse
    {
        $tenantId = $request->user()?->tenant_id;

        $types = LetterType::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('tenant_id')->orWhere('tenant_id', $tenantId))
            ->orderBy('name')
            ->get();

        return $this->success($types);
    }

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('letter.view'), 403);

        $letters = LetterRequest::query()
            ->with(['type:id,code,name', 'resident:id,name'])
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($letters);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('letter.request'), 403);

        $validated = $request->validate([
            'type_id' => ['required', 'uuid', 'exists:letter_types,id'],
            'resident_id' => ['required', 'uuid', 'exists:residents,id'],
            'data' => ['nullable', 'array'],
        ]);

        $letter = LetterRequest::query()->create([
            'type_id' => $validated['type_id'],
            'resident_id' => $validated['resident_id'],
            'requested_by' => $request->user()->id,
            'data' => $validated['data'] ?? [],
            'status' => 'draft',
        ]);

        return $this->success($letter, 'Pengajuan surat dibuat (draft).', 201);
    }

    public function show(Request $request, LetterRequest $letter): JsonResponse
    {
        abort_unless($request->user()?->can('letter.view'), 403);

        $letter->load(['type', 'resident:id,name', 'approvals']);

        return $this->success($letter);
    }

    public function submit(Request $request, LetterRequest $letter): JsonResponse
    {
        abort_unless($request->user()?->can('letter.request'), 403);

        if ($letter->status !== 'draft') {
            return $this->error('Hanya surat berstatus draft yang dapat diajukan.', 422);
        }

        $letter->update(['status' => 'submitted']);
        $this->logApproval($letter, (string) $request->user()->id, 'submitted');

        return $this->success($letter, 'Surat berhasil diajukan.');
    }

    public function verify(Request $request, LetterRequest $letter): JsonResponse
    {
        abort_unless($request->user()?->can('letter.verify'), 403);

        if ($letter->status !== 'submitted') {
            return $this->error('Hanya surat berstatus submitted yang dapat diverifikasi.', 422);
        }

        $letter->update(['status' => 'verified']);
        $this->logApproval($letter, (string) $request->user()->id, 'verified', $request->input('note'));

        return $this->success($letter, 'Surat berhasil diverifikasi.');
    }

    public function approve(
        Request $request,
        LetterRequest $letter,
        GenerateLetterNumber $numberGenerator,
    ): JsonResponse {
        abort_unless($request->user()?->can('letter.approve'), 403);

        if (! in_array($letter->status, ['submitted', 'verified'], true)) {
            return $this->error('Status surat tidak valid untuk disetujui.', 422);
        }

        $letter->load(['type', 'tenant']);

        $number = $numberGenerator->execute(
            (string) $letter->tenant_id,
            (string) ($letter->tenant->code ?? 'RT'),
            (string) ($letter->type->code ?? 'UMUM'),
        );

        $letter->update([
            'number' => $number,
            'status' => 'issued',
            'verify_token' => hash('sha256', (string) Str::uuid7().$letter->id),
            'signed_by' => $request->user()->id,
            'issued_at' => now(),
        ]);

        $this->logApproval($letter, (string) $request->user()->id, 'issued', $request->input('note'));

        return $this->success($letter, 'Surat disetujui dan diterbitkan.');
    }

    public function reject(Request $request, LetterRequest $letter): JsonResponse
    {
        abort_unless($request->user()?->can('letter.approve') || $request->user()?->can('letter.verify'), 403);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if (in_array($letter->status, ['issued', 'rejected'], true)) {
            return $this->error('Surat tidak dapat ditolak pada status ini.', 422);
        }

        $letter->update([
            'status' => 'rejected',
            'rejected_reason' => $validated['reason'],
        ]);

        $this->logApproval($letter, (string) $request->user()->id, 'rejected', $validated['reason']);

        return $this->success($letter, 'Surat ditolak.');
    }

    public function download(Request $request, LetterRequest $letter): JsonResponse
    {
        abort_unless($request->user()?->can('letter.view'), 403);

        if ($letter->status !== 'issued') {
            return $this->error('Surat belum diterbitkan.', 422);
        }

        $letter->load(['type', 'tenant', 'resident']);

        return $this->success([
            'id' => $letter->id,
            'number' => $letter->number,
            'pdf_path' => $letter->pdf_path,
            'pdf_sha256' => $letter->pdf_sha256,
            'verify_url' => url("/api/verify/{$letter->verify_token}"),
            'render_payload' => [
                'letter_number' => $letter->number,
                'letter_title' => $letter->type->name ?? 'SURAT PENGANTAR',
                'tenant_name' => $letter->tenant->name ?? '',
                'tenant_address' => $letter->tenant->address ?? '',
                'resident_name' => $letter->resident->name ?? '',
                'resident_nik_masked' => $letter->resident->maskedNik(),
                'purpose' => $letter->data['keperluan'] ?? '-',
                'verify_url' => url("/api/verify/{$letter->verify_token}"),
            ],
        ]);
    }

    private function logApproval(LetterRequest $letter, string $actorId, string $action, ?string $note = null): void
    {
        LetterApproval::query()->create([
            'request_id' => $letter->id,
            'actor_id' => $actorId ?: null,
            'action' => $action,
            'note' => $note,
            'acted_at' => now(),
        ]);
    }
}
