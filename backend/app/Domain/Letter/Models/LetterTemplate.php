<?php

namespace App\Domain\Letter\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LetterTemplate extends Model
{
    use HasUuids;

    protected $fillable = ['tenant_id', 'name', 'body', 'version'];

    public function newUniqueId(): string
    {
        return (string) Str::uuid7();
    }
}
