<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Court;
use App\Models\Player;
use App\Models\SessionBooking;
use App\Models\SportsSession;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Services\NearbyMedicalService;

class SportConnectApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($coach = Coach::where('email', $request->email)->first()) {
            if (Hash::check($request->password, $coach->password)) {
                return response()->json([
                    'status' => 'success',
                    'role' => 'coach',
                    'user' => [
                        'id' => $coach->id,
                        'name' => $coach->name,
                        'email' => $coach->email,
                        'preferred_sport' => $coach->sport_specialty,
                        'skill_tier' => $coach->skill_tier,
                        'is_verified' => $coach->is_verified,
                    ],
                ]);
            }
        }

        if ($player = Player::where('email', $request->email)->first()) {
            if (Hash::check($request->password, $player->password)) {
                return response()->json([
                    'status' => 'success',
                    'role' => 'player',
                    'user' => [
                        'id' => $player->id,
                        'name' => $player->name,
                        'email' => $player->email,
                        'preferred_sport' => $player->preferred_sport,
                        'skill_tier' => $player->skill_tier,
                    ],
                ]);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid credentials.',
        ], 401);
    }

    public function courts(Request $request)
    {
        $query = Court::where('status', 'available');

        if ($request->filled('sport_type')) {
            $query->where('sport_type', $request->sport_type);
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        $courts = $query->get()->map(fn (Court $court) => [
            'id' => $court->id,
            'name' => $court->name,
            'sport_type' => $court->sport_type,
            'state' => $court->state,
            'area' => $court->area,
            'address' => $court->address,
            'hourly_rate' => (float) $court->hourly_rate,
            'coordinates' => $court->resolved_coordinates,
            'google_maps_url' => $court->google_maps_url,
            'waze_url' => $court->waze_url,
        ]);

        return response()->json([
            'count' => $courts->count(),
            'data' => $courts,
        ]);
    }

    public function coaches()
    {
        $coaches = Coach::select('id', 'name', 'email', 'phone', 'sport_specialty', 'skill_tier', 'coaching_rate', 'is_verified')
            ->get();

        return response()->json([
            'count' => $coaches->count(),
            'data' => $coaches,
        ]);
    }

    public function sessions(Request $request)
    {
        SportsSession::autoCompleteExpired();

        $query = SportsSession::with(['court', 'coach', 'confirmedBookings.player', 'confirmedBookings.coach'])
            ->whereIn('status', ['open', 'full']);

        if ($request->filled('sport_type')) {
            $query->whereHas('court', fn ($q) => $q->where('sport_type', $request->sport_type));
        }

        if ($request->filled('state')) {
            $query->whereHas('court', fn ($q) => $q->where('state', $request->state));
        }

        if ($request->filled('mode')) {
            $query->where('mode', $request->mode);
        }

        if ($request->filled('skill_tier')) {
            $query->where('skill_tier', $request->skill_tier);
        }

        $sessions = $query->orderBy('session_date')->get()->map(fn ($session) => $this->formatSession($session));

        return response()->json([
            'count' => $sessions->count(),
            'data' => $sessions,
        ]);
    }

    public function showSession(SportsSession $sportsSession)
    {
        $sportsSession->load(['court', 'coach', 'confirmedBookings.player', 'confirmedBookings.coach']);

        return response()->json([
            'data' => $this->formatSession($sportsSession),
        ]);
    }

    public function bookSession(Request $request, SportsSession $sportsSession)
    {
        $validated = $request->validate([
            'role' => 'required|in:player,coach',
            'user_id' => 'required|integer',
            'joined_as' => 'nullable|in:player,coach',
            'payment_method' => 'nullable|string|max:50',
        ]);

        $filledCount = $sportsSession->confirmedBookings()->count();
        if ($sportsSession->status !== 'open' || $filledCount >= $sportsSession->max_players) {
            return response()->json(['status' => 'error', 'message' => 'Session is already full.'], 422);
        }

        $joinedAs = ($validated['role'] === 'coach' && ($validated['joined_as'] ?? 'player') === 'coach' && $sportsSession->mode === 'Skill-Leveled')
            ? 'coach'
            : 'player';

        $booking = SessionBooking::create([
            'sports_session_id' => $sportsSession->id,
            'player_id' => $validated['role'] === 'player' ? $validated['user_id'] : null,
            'coach_id' => $validated['role'] === 'coach' ? $validated['user_id'] : null,
            'joined_as' => $joinedAs,
            'booking_ref' => 'SC-' . strtoupper(Str::random(6)),
            'amount_paid' => $sportsSession->price_per_slot,
            'payment_method' => $validated['payment_method'] ?? 'Flutter In-App FPX',
            'status' => 'confirmed',
        ]);

        if (($filledCount + 1) >= $sportsSession->max_players) {
            $sportsSession->update(['status' => 'full']);
        }

        return response()->json([
            'status' => 'success',
            'booking_ref' => $booking->booking_ref,
            'joined_as' => $booking->joined_as,
            'amount_paid' => $booking->amount_paid,
        ], 201);
    }

    public function tournaments(Request $request)
    {
        Tournament::autoCompleteExpired();

        $query = Tournament::with(['court', 'coach', 'confirmedEntries'])
            ->whereIn('status', ['approved', 'full']);

        if ($request->filled('sport_type')) {
            $query->whereHas('court', fn ($q) => $q->where('sport_type', $request->sport_type));
        }

        if ($request->filled('state')) {
            $query->whereHas('court', fn ($q) => $q->where('state', $request->state));
        }

        $tournaments = $query->orderBy('tournament_date')->get()->map(function (Tournament $t) {
            $filled = $t->confirmedEntries->count();

            return [
                'id' => $t->id,
                'title' => $t->title,
                'sport_type' => $t->court->sport_type,
                'court_name' => $t->court->name,
                'state' => $t->court->state,
                'format' => $t->format,
                'entry_type' => $t->entry_type,
                'skill_tier' => $t->skill_tier,
                'entry_fee' => (float) $t->entry_fee,
                'prize_pool' => (float) $t->prize_pool,
                'max_entries' => $t->max_entries,
                'entries_filled' => $filled,
                'entries_remaining' => max(0, $t->max_entries - $filled),
                'team_size' => $t->team_size,
                'tournament_date' => $t->tournament_date->toIso8601String(),
                'status' => $t->status,
                'coordinates' => $t->court->resolved_coordinates,
                'google_maps_url' => $t->court->google_maps_url,
                'waze_url' => $t->court->waze_url,
                'organizer' => [
                    'id' => $t->coach->id,
                    'name' => $t->coach->name,
                    'is_verified' => $t->coach->is_verified,
                ],
            ];
        });

        return response()->json([
            'count' => $tournaments->count(),
            'data' => $tournaments,
        ]);
    }

    private function formatSession(SportsSession $session): array
    {
        $filled = $session->confirmedBookings->count();

        return [
            'id' => $session->id,
            'title' => $session->title,
            'sport_type' => $session->court->sport_type,
            'court_name' => $session->court->name,
            'state' => $session->court->state,
            'address' => $session->address,
            'coordinates' => $session->court->resolved_coordinates,
            'google_maps_url' => $session->court->google_maps_url,
            'waze_url' => $session->court->waze_url,
            'mode' => $session->mode,
            'skill_tier' => $session->skill_tier,
            'price_per_slot' => (float) $session->price_per_slot,
            'max_players' => $session->max_players,
            'slots_filled' => $filled,
            'slots_remaining' => max(0, $session->max_players - $filled),
            'session_date' => $session->session_date->toIso8601String(),
            'status' => $session->status,
            'lead_coach' => $session->coach ? [
                'id' => $session->coach->id,
                'name' => $session->coach->name,
                'is_verified' => $session->coach->is_verified,
            ] : null,
            'roster' => $session->confirmedBookings->map(fn ($b) => [
                'name' => $b->participant_name,
                'joined_as' => $b->joined_as,
                'attended' => $b->attended,
            ])->values(),
        ];
    }

    public function nearbyMedical(Request $request, Court $court, NearbyMedicalService $service)
    {
       $radius = (int) $request->query('radius', 5);
       $type = (string) $request->query('type', 'all');

       return response()->json($service->findForCourt($court, $radius, $type));
    }
}