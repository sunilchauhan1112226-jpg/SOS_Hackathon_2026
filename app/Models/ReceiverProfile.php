<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceiverProfile extends Model
{
    protected $fillable = [
        'user_id',
        'organization_name',
        'address',
        'preferred_contact_method',
        'total_requests',
        'total_fulfilled',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_requests'  => 'integer',
            'total_fulfilled' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
