<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HospitalProfile extends Model
{
    protected $fillable = [
        'user_id', 'hospital_name', 'license_number', 'address',
        'contact_person', 'website', 'logo_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bloodRequests(): HasMany
    {
        return $this->hasMany(BloodRequest::class, 'hospital_id');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'hospital_id');
    }

    public function donors(): BelongsToMany
    {
        return $this->belongsToMany(DonorProfile::class, 'hospital_donor')
            ->withPivot(['relationship_type', 'status', 'initiated_by', 'notes', 'last_contacted_at'])
            ->withTimestamps();
    }
}
