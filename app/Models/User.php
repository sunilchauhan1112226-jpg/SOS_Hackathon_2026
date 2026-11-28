<?php

namespace App\Models;



use App\Enums\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone',
        'role', 'status', 'city', 'latitude', 'longitude',
        'google_id', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => UserRole::class,
            'latitude'          => 'float',
            'longitude'         => 'float',
        ];
    }

    /* ---------- Relationships ---------- */
    public function donorProfile(): HasOne     { return $this->hasOne(DonorProfile::class); }
    public function hospitalProfile(): HasOne  { return $this->hasOne(HospitalProfile::class); }
    public function receiverProfile(): HasOne  { return $this->hasOne(ReceiverProfile::class); }
    public function bloodRequests(): HasMany   { return $this->hasMany(BloodRequest::class, 'requester_id'); }

    /* ---------- Role helpers ---------- */
    public function isDonor(): bool    { return $this->role === UserRole::Donor; }
    public function isSeeker(): bool   { return $this->role === UserRole::Seeker; }
    public function isHospital(): bool { return $this->role === UserRole::Hospital; }
    public function isAdmin(): bool    { return $this->role === UserRole::Admin; }
    public function isActive(): bool   { return $this->status === 'active'; }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        return match ($panel->getId()) {
            'hospital' => $this->isHospital() && $this->hospitalProfile()->exists(),
            'admin'    => $this->isAdmin(),
            default    => false,
        };
    }
}
