<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HospitalDonar extends Model
{
    protected $table = 'hospital_donor';

    protected $fillable = [
        'hospital_profile_id',
        'donor_profile_id',
        'relationship_type',
        'status',
        'initiated_by',
        'notes',
        'last_contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'last_contacted_at' => 'datetime',
        ];
    }

    public function hospitalProfile(): BelongsTo
    {
        return $this->belongsTo(HospitalProfile::class);
    }

    public function donorProfile(): BelongsTo
    {
        return $this->belongsTo(DonorProfile::class);
    }
}
