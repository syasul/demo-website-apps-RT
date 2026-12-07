<?php

namespace App\Domain\Finance\Models;

use App\Domain\Tenant\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CashAccount extends Model
{
    use BelongsToTenant, HasUuids;

    protected $fillable = ['tenant_id', 'name', 'balance'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['balance' => 'integer'];
    }

    public function newUniqueId(): string
    {
        return (string) Str::uuid7();
    }
}
