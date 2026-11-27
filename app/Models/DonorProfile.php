<?php

namespace App\Models;

use App\Enums\BloodGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonorProfile extends Model
{
    protected $fillable = [
        'user_id', 'blood_group', 'date_of_birth', 'gender', 'weight_kg',
        'last_donation_date', 'medical_notes', 'is_available', 'is_eligible',
        'total_donations', 'qr_code_path', 'donor_card_path',
    ];

    protected function casts(): array
    {
        return [
            'blood_group'        => BloodGroup::class,
            'date_of_birth'      => 'date',
            'last_donation_date' => 'date',
            'weight_kg'          => 'decimal:2',
            'is_available'       => 'boolean',
            'is_eligible'        => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function requestMatches(): HasMany
    {
        return $this->hasMany(DonorRequestMatch::class);
    }

    public function hospitals(): BelongsToMany
    {
        return $this->belongsToMany(HospitalProfile::class, 'hospital_donor')
            ->withPivot(['relationship_type', 'status', 'initiated_by', 'notes', 'last_contacted_at'])
            ->withTimestamps();
    }

    public function matchedRequests(): BelongsToMany
    {
        return $this->belongsToMany(BloodRequest::class, 'donor_request_matches')
            ->using(DonorRequestMatch::class)
            ->withPivot(['match_score', 'distance_km', 'status', 'notified_at', 'responded_at'])
            ->withTimestamps();
    }

    /* ---------- Scopes (used by the matching service) ---------- */

    public function scopeAvailable(Builder $q): Builder
    {
        return $q->where('is_available', true);
    }

    public function scopeEligible(Builder $q): Builder
    {
        return $q->where('is_eligible', true);
    }

    public function scopeWithBloodGroups(Builder $q, array $groups): Builder
    {
        return $q->whereIn('blood_group', BloodGroup::values($groups));
    }

    /** Only donors whose user account is approved/active. */
    public function scopeApproved(Builder $q): Builder
    {
        return $q->whereHas('user', fn ($u) => $u->where('status', 'approved'));
    }
}
