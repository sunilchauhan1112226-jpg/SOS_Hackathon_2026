<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestStatusLog extends Model
{
    public $timestamps = false; // table only has created_at (set by DB default)

    protected $fillable = ['blood_request_id', 'status', 'changed_by', 'note'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
