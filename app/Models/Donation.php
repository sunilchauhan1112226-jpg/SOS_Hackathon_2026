<?php

namespace App\Models;

use App\Enums\BloodGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'donor_profile_id', 'blood_request_id', 'match_id', 'hospital_id',
        'donated_at', 'units_donated', 'blood_group', 'hemoglobin_level',
        'notes', 'certificate_number', 'certificate_path', 'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'donated_at'       => 'datetime',
            'blood_group'      => BloodGroup::class,
            'hemoglobin_level' => 'decimal:2',
        ];
    }

    public function donorProfile(): BelongsTo
    {
        return $this->belongsTo(DonorProfile::class);
    }

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(DonorRequestMatch::class, 'match_id');
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(HospitalProfile::class, 'hospital_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
