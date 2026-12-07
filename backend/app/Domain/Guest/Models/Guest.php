<?php

namespace App\Domain\Guest\Models;

use App\Domain\Tenant\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guest extends Model
{
    use BelongsToTenant, HasUuids;

    protected $fillable = [
        'tenant_id',
        'reported_by',
        'name',
        'phone',
        'purpose',
        'host_address',
        'arrived_at',
        'expected_leave_at',
        'left_at',
        'qr_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'arrived_at' => 'datetime',
            'expected_leave_at' => 'datetime',
            'left_at' => 'datetime',
        ];
    }

    public function newUniqueId(): string
    {
        return (string) Str::uuid7();
    }
}
