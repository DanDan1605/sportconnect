<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $fillable = [
        'court_id',
        'coach_id',
        'title',
        'format',
        'entry_type',
        'skill_tier',
        'entry_fee',
        'prize_pool',
        'max_entries',
        'team_size',
        'tournament_date',
        'rules',
        'status',
        'admin_feedback',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'tournament_date' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public static function autoCompleteExpired(): void
    {
        static::whereIn('status', ['approved', 'full'])
            ->where('tournament_date', '<', now())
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

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function entries()
    {
        return $this->hasMany(TournamentEntry::class);
    }

    public function confirmedEntries()
    {
        return $this->hasMany(TournamentEntry::class)->where('status', 'confirmed');
    }

    /**
     * Checks whether another approved/full tournament or confirmed court rental
     * already occupies the same court on the same calendar day.
     */
    public function getVenueConflictsAttribute(): array
    {
        $date = $this->tournament_date?->toDateString();
        if (! $date || ! $this->court_id) {
            return [];
        }

        $conflicts = [];

        $otherTournaments = static::where('court_id', $this->court_id)
            ->where('id', '!=', $this->id ?? 0)
            ->whereIn('status', ['approved', 'full'])
            ->whereDate('tournament_date', $date)
            ->get();

        foreach ($otherTournaments as $other) {
            $conflicts[] = "Tournament: {$other->title} ({$other->tournament_date->format('h:i A')})";
        }

        $courtRentals = CourtBooking::where('court_id', $this->court_id)
            ->where('status', 'confirmed')
            ->whereDate('booking_date', $date)
            ->get();

        foreach ($courtRentals as $rental) {
            $conflicts[] = "Court Rental: {$rental->booking_ref} ({$rental->start_time}, {$rental->duration_hours} hr)";
        }

        return $conflicts;
    }

    public function getEntryTypeLabelAttribute(): string
    {
        return match ($this->entry_type) {
            'solo' => 'Solo Only',
            'team' => 'Team Only',
            default => 'Solo or Team',
        };
    }
}