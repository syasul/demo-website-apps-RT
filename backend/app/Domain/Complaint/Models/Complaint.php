<?php

namespace App\Domain\Complaint\Models;

use App\Domain\Tenant\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Complaint extends Model
{
    use BelongsToTenant, HasUuids, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'reported_by',
        'assigned_to',
        'category',
        'title',
        'description',
        'location',
        'photo_path',
        'priority',
        'status',
    ];

    public function newUniqueId(): string
    {
        return (string) Str::uuid7();
    }

    /**
     * @return HasMany<ComplaintComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(ComplaintComment::class, 'complaint_id');
    }
}
