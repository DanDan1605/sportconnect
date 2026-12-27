<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Coach extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'sport_specialty',
        'skill_tier',
        'coaching_rate',
        'is_verified',
        'certification_note',
        'certificate_path'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    public function sessions()
    {
        return $this->hasMany(SportsSession::class);
    }

    public function bookings()
    {
        return $this->hasMany(SessionBooking::class);
    }

    public function tournaments()
    {
        return $this->hasMany(Tournament::class);
    }
    
    public function getCertificateUrlAttribute(): ?string
    {
        return $this->certificate_path ? asset('storage/' . $this->certificate_path) : null;
    }
}