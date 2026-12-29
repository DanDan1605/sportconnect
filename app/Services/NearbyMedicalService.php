<?php

namespace App\Services;

use App\Models\Court;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NearbyMedicalService
{
    /**
     * Find nearby hospitals and clinics around a court's coordinates.
     * Uses Laravel caching + Overpass API (OpenStreetMap), with automatic
     * fallback to a curated KL/Selangor dataset if the external API fails.
     */
    public function findForCourt(Court $court, int $radiusKm = 5, string $type = 'all'): array
    {
        $radiusKm = max(1, min(15, $radiusKm));
        $type = in_array($type, ['all', 'hospital', 'clinic'], true) ? $type : 'all';

        $coords = $court->resolved_coordinates;
        $lat = (float) $coords['lat'];
        $lng = (float) $coords['lng'];

        $cacheKey = "nearby_medical:court:{$court->id}:r{$radiusKm}";

        if (Cache::has($cacheKey)) {
            $items = Cache::get($cacheKey);
            $source = 'cache';
            $message = 'Loaded from server cache (OpenStreetMap data).';
        } else {
            $liveItems = $this->fetchFromOverpass($lat, $lng, $radiusKm);

            if ($liveItems !== null) {
                // Cache successful live lookups for 24 hours to respect Overpass rate limits
                Cache::put($cacheKey, $liveItems, now()->addHours(24));
                $items = $liveItems;
                $source = 'live';
                $message = 'Live results fetched from OpenStreetMap Overpass API.';
            } else {
                // Do not cache fallback for 24h so the next lookup retries Overpass once recovered
                $items = $this->fallbackFacilities($lat, $lng, max($radiusKm, 15));
                $source = 'fallback';
                $message = 'Live OpenStreetMap lookup unavailable; showing reference KL & Selangor hospitals.';
            }
        }

        if ($type !== 'all') {
            $items = array_values(array_filter($items, fn (array $item) => $item['type'] === $type));
        }

        return [
            'court' => [
                'id' => $court->id,
                'name' => $court->name,
                'area' => $court->area,
                'state' => $court->state,
                'coordinates' => ['lat' => $lat, 'lng' => $lng],
            ],
            'radius_km' => $radiusKm,
            'filter_type' => $type,
            'source' => $source,
            'message' => $message,
            'emergency_number' => '999',
            'attribution' => '© OpenStreetMap contributors',
            'fetched_at' => now()->toIso8601String(),
            'count' => count($items),
            'data' => array_slice($items, 0, 12),
        ];
    }

    private function fetchFromOverpass(float $lat, float $lng, int $radiusKm): ?array
    {
        $radiusMeters = $radiusKm * 1000;

        $query = <<<QL
[out:json][timeout:10];
(
  nwr["amenity"="hospital"](around:{$radiusMeters},{$lat},{$lng});
  nwr["amenity"="clinic"](around:{$radiusMeters},{$lat},{$lng});
);
out center 30;
QL;

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'SportConnect-FYP/1.0 (KL-Selangor Sports Safety Demo)',
            ])
                ->connectTimeout(3)
                ->timeout(6)
                ->retry(1, 250, function ($exception) {
                    if ($exception instanceof ConnectionException) {
                        return false; // Fail fast to fallback if offline
                    }

                    $status = $exception->response?->status();

                    return in_array($status, [429, 503], true);
                }, throw: false)
                ->asForm()
                ->post('https://overpass-api.de/api/interpreter', [
                    'data' => $query,
                ]);

            if (! $response->successful()) {
                Log::warning('Overpass API non-OK response', ['status' => $response->status()]);

                return null;
            }

            $elements = $response->json('elements');
            if (! is_array($elements)) {
                return null;
            }

            $results = [];
            $seen = [];

            foreach ($elements as $el) {
                $tags = $el['tags'] ?? [];
                $name = trim($tags['name'] ?? '');
                if ($name === '') {
                    continue;
                }

                $fLat = $el['lat'] ?? $el['center']['lat'] ?? null;
                $fLng = $el['lon'] ?? $el['center']['lon'] ?? null;
                if ($fLat === null || $fLng === null) {
                    continue;
                }

                $dedupeKey = strtolower($name);
                if (isset($seen[$dedupeKey])) {
                    continue;
                }
                $seen[$dedupeKey] = true;

                $amenity = ($tags['amenity'] ?? 'clinic') === 'hospital' ? 'hospital' : 'clinic';
                $distanceKm = $this->haversineKm($lat, $lng, (float) $fLat, (float) $fLng);

                $results[] = [
                    'name' => $name,
                    'type' => $amenity,
                    'emergency' => ($tags['emergency'] ?? '') === 'yes',
                    'phone' => $tags['phone'] ?? $tags['contact:phone'] ?? null,
                    'opening_hours' => $tags['opening_hours'] ?? null,
                    'address' => $tags['addr:street'] ?? $tags['addr:full'] ?? null,
                    'distance_km' => round($distanceKm, 2),
                    'coordinates' => [
                        'lat' => (float) $fLat,
                        'lng' => (float) $fLng,
                    ],
                    'google_maps_url' => $this->googleMapsDirectionsUrl($lat, $lng, (float) $fLat, (float) $fLng),
                    'waze_url' => "https://waze.com/ul?ll={$fLat},{$fLng}&navigate=yes",
                ];
            }

            usort($results, fn (array $a, array $b) => $a['distance_km'] <=> $b['distance_km']);

            return $results;
        } catch (\Throwable $e) {
            Log::warning('Overpass API request failed', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Curated KL & Selangor hospital fallback so safety lookup remains available
     * during Overpass throttling, timeouts, or offline demo environments.
     */
    private function fallbackFacilities(float $courtLat, float $courtLng, int $radiusKm): array
    {
        $hospitals = [
            ['name' => 'Hospital Kuala Lumpur (HKL)', 'lat' => 3.17389, 'lng' => 101.70170, 'phone' => '03-2615 5555', 'emergency' => true, 'address' => 'Jalan Pahang, Kuala Lumpur'],
            ['name' => 'Pantai Hospital Kuala Lumpur', 'lat' => 3.1202, 'lng' => 101.6672, 'phone' => '03-2296 0888', 'emergency' => true, 'address' => 'No. 8, Jalan Bukit Pantai, Kuala Lumpur'],
            ['name' => 'Pusat Perubatan Universiti Malaya (PPUM)', 'lat' => 3.11200, 'lng' => 101.65278, 'phone' => null, 'emergency' => true, 'address' => 'Jalan Universiti, Lembah Pantai'],
            ['name' => 'Hospital Tung Shin', 'lat' => 3.1462, 'lng' => 101.7041, 'phone' => null, 'emergency' => true, 'address' => 'Jalan Pudu, Kuala Lumpur'],
            ['name' => 'Sunway Medical Centre', 'lat' => 3.06629, 'lng' => 101.60855, 'phone' => '03-7491 9191', 'emergency' => true, 'address' => '5, Jalan Lagoon Selatan, Bandar Sunway'],
            ['name' => 'Subang Jaya Medical Centre (SJMC)', 'lat' => 3.0791, 'lng' => 101.5939, 'phone' => null, 'emergency' => true, 'address' => 'Subang Jaya, Selangor'],
            ['name' => 'KMI Kelana Jaya Medical Centre', 'lat' => 3.1084, 'lng' => 101.5953, 'phone' => null, 'emergency' => true, 'address' => 'Kelana Jaya, Petaling Jaya'],
            ['name' => 'SALAM Shah Alam Specialist Hospital', 'lat' => 3.0491, 'lng' => 101.5352, 'phone' => null, 'emergency' => true, 'address' => 'Shah Alam, Selangor'],
            ['name' => 'Hospital Shah Alam', 'lat' => 3.0709, 'lng' => 101.4897, 'phone' => null, 'emergency' => true, 'address' => 'Seksyen 7, Shah Alam'],
            ['name' => 'Pusat Perubatan Kajang Plaza (KPMC)', 'lat' => 2.9956, 'lng' => 101.7880, 'phone' => null, 'emergency' => true, 'address' => 'Kajang, Selangor'],
        ];

        $results = [];
        foreach ($hospitals as $h) {
            $distanceKm = $this->haversineKm($courtLat, $courtLng, $h['lat'], $h['lng']);
            if ($distanceKm <= $radiusKm) {
                $results[] = [
                    'name' => $h['name'],
                    'type' => 'hospital',
                    'emergency' => $h['emergency'],
                    'phone' => $h['phone'],
                    'opening_hours' => null,
                    'address' => $h['address'],
                    'distance_km' => round($distanceKm, 2),
                    'coordinates' => ['lat' => $h['lat'], 'lng' => $h['lng']],
                    'google_maps_url' => $this->googleMapsDirectionsUrl($courtLat, $courtLng, $h['lat'], $h['lng']),
                    'waze_url' => "https://waze.com/ul?ll={$h['lat']},{$h['lng']}&navigate=yes",
                ];
            }
        }

        usort($results, fn (array $a, array $b) => $a['distance_km'] <=> $b['distance_km']);

        return $results;
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    private function googleMapsDirectionsUrl(float $fromLat, float $fromLng, float $toLat, float $toLng): string
    {
        return "https://www.google.com/maps/dir/?api=1&origin={$fromLat},{$fromLng}&destination={$toLat},{$toLng}";
    }
}