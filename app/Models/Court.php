<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    protected $fillable = [
        'name',
        'sport_type',
        'state',
        'area',
        'address',
        'latitude',
        'longitude',
        'hourly_rate',
        'status',
    ];

    public function sportsSessions()
    {
        return $this->hasMany(SportsSession::class);
    }

    public function courtBookings()
    {
        return $this->hasMany(CourtBooking::class);
    }

    /**
     * Indirect geolocation: uses exact lat/lng if saved, otherwise resolves
     * approximate KL/Selangor district coordinates automatically.
     */
    public function getResolvedCoordinatesAttribute(): array
    {
        if ($this->latitude && $this->longitude) {
            return [
                'lat' => (float) $this->latitude,
                'lng' => (float) $this->longitude,
            ];
        }

        $areaPresets = [
            'bangsar' => ['lat' => 3.1292, 'lng' => 101.6712],
            'cheras' => ['lat' => 3.0827, 'lng' => 101.7375],
            'mont kiara' => ['lat' => 3.1653, 'lng' => 101.6524],
            'bukit jalil' => ['lat' => 3.0587, 'lng' => 101.6917],
            'setapak' => ['lat' => 3.1965, 'lng' => 101.7145],
            'petaling jaya' => ['lat' => 3.1073, 'lng' => 101.6067],
            'pj' => ['lat' => 3.1073, 'lng' => 101.6067],
            'shah alam' => ['lat' => 3.0733, 'lng' => 101.5185],
            'subang' => ['lat' => 3.0493, 'lng' => 101.5855],
            'subang jaya' => ['lat' => 3.0493, 'lng' => 101.5855],
            'puchong' => ['lat' => 3.0327, 'lng' => 101.6188],
            'klang' => ['lat' => 3.0449, 'lng' => 101.4456],
        ];

        $key = strtolower(trim($this->area ?? ''));
        if (isset($areaPresets[$key])) {
            return $areaPresets[$key];
        }

        return $this->state === 'Selangor'
            ? ['lat' => 3.0738, 'lng' => 101.5183]
            : ['lat' => 3.1390, 'lng' => 101.6869];
    }

    public function getGoogleMapsUrlAttribute(): string
    {
        $query = urlencode(trim(($this->address ?: $this->name) . ', ' . $this->area . ', ' . $this->state));

        return "https://www.google.com/maps/search/?api=1&query={$query}";
    }

    public function getWazeUrlAttribute(): string
    {
        $coords = $this->resolved_coordinates;

        return "https://waze.com/ul?ll={$coords['lat']},{$coords['lng']}&navigate=yes";
    }
}