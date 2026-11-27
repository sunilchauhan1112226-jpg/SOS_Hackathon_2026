<?php

namespace App\Models;

use App\Enums\BloodGroup;
use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BloodRequest extends Model
{
    protected $fillable = [
        'requester_id', 'hospital_id', 'patient_name', 'blood_group', 'units_needed',
        'urgency', 'needed_by_date', 'city', 'latitude', 'longitude',
        'hospital_name_free_text', 'contact_phone', 'notes', 'status',
        'matched_at', 'fulfilled_at',
    ];

    protected function casts(): array
    {
        return [
            'blood_group'    => BloodGroup::class,
            'status'         => RequestStatus::class,
            'needed_by_date' => 'date',
            'latitude'       => 'float',
            'longitude'      => 'float',
            'matched_at'     => 'datetime',
            'fulfilled_at'   => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(HospitalProfile::class, 'hospital_id');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(DonorRequestMatch::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(RequestStatusLog::class)->latest('created_at');
    }

    public function donors(): BelongsToMany
    {
        return $this->belongsToMany(DonorProfile::class, 'donor_request_matches')
            ->using(DonorRequestMatch::class)
            ->withPivot(['match_score', 'distance_km', 'status', 'notified_at', 'responded_at'])
            ->withTimestamps();
    }

    public function scopeOpen(Builder $q): Builder
    {
        return $q->whereIn('status', [RequestStatus::Pending->value, RequestStatus::Matched->value]);
    }

    /** Write a timeline entry and update the status in one call. */
    public function changeStatus(RequestStatus $status, ?int $userId = null, ?string $note = null): void
    {
        $this->update(['status' => $status]);

        $this->statusLogs()->create([
            'status'     => $status->value,
            'changed_by' => $userId,
            'note'       => $note,
        ]);
    }
}
