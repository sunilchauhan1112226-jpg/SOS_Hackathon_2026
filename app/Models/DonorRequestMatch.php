<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class DonorRequestMatch extends Pivot
{
    protected $table = 'donor_request_matches';

    public $incrementing = true;

    protected $fillable = [
        'blood_request_id', 'donor_profile_id', 'match_score',
        'distance_km', 'status', 'notified_at', 'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'match_score'  => 'float',
            'distance_km'  => 'float',
            'notified_at'  => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function donorProfile(): BelongsTo
    {
        return $this->belongsTo(DonorProfile::class);
    }
}
