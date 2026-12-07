<?php

namespace App\Domain\Complaint\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ComplaintComment extends Model
{
    use HasUuids;

    protected $fillable = ['complaint_id', 'user_id', 'body'];

    public function newUniqueId(): string
    {
        return (string) Str::uuid7();
    }
}
