<?php

namespace App\Domain\Finance\Models;

use App\Domain\Tenant\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use LogicException;

/**
 * @property Carbon $transaction_date
 */
class CashTransaction extends Model
{
    use BelongsToTenant, HasUuids;

    protected $fillable = [
        'tenant_id',
        'account_id',
        'type',
        'category',
        'amount',
        'transaction_date',
        'description',
        'attachment_path',
        'reversal_of_id',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'transaction_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): never {
            throw new LogicException('Transaksi kas bersifat immutable. Gunakan jurnal pembalik.');
        });

        static::deleting(function (): never {
            throw new LogicException('Transaksi kas tidak boleh dihapus. Gunakan jurnal pembalik.');
        });
    }

    public function newUniqueId(): string
    {
        return (string) Str::uuid7();
    }
}
