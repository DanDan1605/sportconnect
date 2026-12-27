<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TournamentEntry extends Model
{
    protected $fillable = [
        'tournament_id',
        'player_id',
        'coach_id',
        'booking_ref',
        'entry_mode',
        'team_name',
        'team_members',
        'amount_paid',
        'payment_method',
        'status',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function getRegistrantNameAttribute(): string
    {
        if ($this->coach_id && $this->coach) {
            return $this->coach->name . ' (Coach)';
        }

        return $this->player?->name ?? 'Unknown Participant';
    }

    public function getDisplayLabelAttribute(): string
    {
        if ($this->entry_mode === 'team' && $this->team_name) {
            return $this->team_name . ' (Team)';
        }

        return $this->registrant_name;
    }
}