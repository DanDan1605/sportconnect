<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionBooking extends Model
{
    protected $fillable = [
        'sports_session_id',
        'player_id',
        'coach_id',
        'joined_as',
        'booking_ref',
        'amount_paid',
        'payment_method',
        'status',
        'attended',
    ];

    protected $casts = [
        'attended' => 'boolean',
    ];

    public function sportsSession()
    {
        return $this->belongsTo(SportsSession::class);
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function getParticipantNameAttribute(): string
    {
        if ($this->coach_id && $this->coach) {
            return $this->coach->name;
        }

        return $this->player?->name ?? 'Unknown Participant';
    }
}