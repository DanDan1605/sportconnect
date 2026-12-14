<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourtBooking extends Model
{
    protected $fillable = [
        'court_id',
        'player_id',
        'coach_id',
        'booking_ref',
        'booking_date',
        'start_time',
        'duration_hours',
        'total_price',
        'payment_method',
        'status',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

    public function court()
    {
        return $this->belongsTo(Court::class);
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function getRenterNameAttribute(): string
    {
        if ($this->coach_id && $this->coach) {
            return $this->coach->name . ' (Coach)';
        }

        return $this->player?->name ?? 'Unknown User';
    }
}