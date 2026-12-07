<?php

namespace App\Domain\Letter\Models;

use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property array<string, mixed>|null $data
 * @property Carbon|null $issued_at
 */
class LetterRequest extends Model
{
    use BelongsToTenant, HasUuids, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'number',
        'type_id',
        'resident_id',
        'requested_by',
        'data',
        'status',
        'pdf_path',
        'pdf_sha256',
        'verify_token',
        'signed_by',
        'issued_at',
        'rejected_reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'array',
            'issued_at' => 'datetime',
        ];
    }

    public function newUniqueId(): string
    {
        return (string) Str::uuid7();
    }

    /**
     * @return BelongsTo<LetterType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(LetterType::class, 'type_id');
    }

    /**
     * @return BelongsTo<Resident, $this>
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'resident_id');
    }

    /**
     * @return HasMany<LetterApproval, $this>
     */
    public function approvals(): HasMany
    {
        return $this->hasMany(LetterApproval::class, 'request_id');
    }
}
