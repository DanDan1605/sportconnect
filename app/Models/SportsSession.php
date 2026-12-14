<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportsSession extends Model
{
    protected $fillable = [
        'court_id',
        'coach_id',
        'title',
        'address',
        'mode',
        'skill_tier',
        'price_per_slot',
        'max_players',
        'session_date',
        'status',
    ];

    protected $casts = [
        'session_date' => 'datetime',
    ];

    public static function autoCompleteExpired(): void
    {
        static::whereIn('status', ['open', 'full'])
            ->where('session_date', '<', now())
            ->update(['status' => 'completed']);
    }

    public function court()
    {
        return $this->belongsTo(Court::class);
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function bookings()
    {
        return $this->hasMany(SessionBooking::class);
    }

    public function confirmedBookings()
    {
        return $this->hasMany(SessionBooking::class)->where('status', 'confirmed');
    }
}