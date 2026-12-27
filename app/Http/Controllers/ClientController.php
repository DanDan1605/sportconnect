<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\CourtBooking;
use App\Models\SessionBooking;
use App\Models\SportsSession;
use App\Models\Tournament;
use App\Models\TournamentEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        SportsSession::autoCompleteExpired();

        $sessionQuery = SportsSession::with(['court', 'coach', 'confirmedBookings.player', 'confirmedBookings.coach'])
            ->whereIn('status', ['open', 'full']);

        if ($request->filled('sport_type')) {
            $sessionQuery->whereHas('court', fn ($q) => $q->where('sport_type', $request->sport_type));
        }

        if ($request->filled('state')) {
            $sessionQuery->whereHas('court', fn ($q) => $q->where('state', $request->state));
        }

        if ($request->filled('mode')) {
            $sessionQuery->where('mode', $request->mode);
        }

        if ($request->filled('skill_tier')) {
            $sessionQuery->where('skill_tier', $request->skill_tier);
        }

        $sessions = $sessionQuery->orderBy('session_date')->get();

        $joinedSessionIds = $this->currentUserBookingsQuery()
            ->where('status', 'confirmed')
            ->pluck('sports_session_id')
            ->toArray();

        $courtQuery = Court::where('status', 'available');

        if ($request->filled('sport_type')) {
            $courtQuery->where('sport_type', $request->sport_type);
        }

        if ($request->filled('state')) {
            $courtQuery->where('state', $request->state);
        }

        $courts = $courtQuery->get();
        $currentUser = $this->currentUser();

        return view('client.explore', compact('sessions', 'courts', 'joinedSessionIds', 'currentUser'));
    }

    public function showBooking(SportsSession $sportsSession)
    {
        $sportsSession->load(['court', 'coach', 'confirmedBookings.player', 'confirmedBookings.coach']);
        $isCoach = Auth::guard('coach')->check();
        $currentUser = $this->currentUser();

        $alreadyBooked = $this->currentUserBookingsQuery()
            ->where('sports_session_id', $sportsSession->id)
            ->where('status', 'confirmed')
            ->exists();

        $tierMatches = $sportsSession->mode === 'Funplay'
            || ($currentUser->skill_tier === $sportsSession->skill_tier);

        return view('client.book', compact('sportsSession', 'isCoach', 'currentUser', 'alreadyBooked', 'tierMatches'));
    }

    public function confirmBooking(Request $request, SportsSession $sportsSession)
    {
        $isCoach = Auth::guard('coach')->check();
        $currentUser = $this->currentUser();

        $request->validate([
            'joined_as' => 'nullable|in:player,coach',
            'payment_method' => 'required|string|max:50',
        ]);

        $alreadyBooked = $this->currentUserBookingsQuery()
            ->where('sports_session_id', $sportsSession->id)
            ->where('status', 'confirmed')
            ->exists();

        if ($alreadyBooked) {
            return redirect()->route('client.bookings')
                ->with('success', 'You have already locked a spot for this session.');
        }

        $filledCount = $sportsSession->confirmedBookings()->count();
        if ($sportsSession->status !== 'open' || $filledCount >= $sportsSession->max_players) {
            return redirect()->route('client.explore')
                ->with('error', 'Sorry, this session is already full.');
        }

        $joinedAs = 'player';
        if ($isCoach && $request->joined_as === 'coach' && $sportsSession->mode === 'Skill-Leveled') {
            $joinedAs = 'coach';
        }

        // Enforce Skill-Tier matching when joining Skill-Leveled matches as a Player
        if ($sportsSession->mode === 'Skill-Leveled' && $joinedAs === 'player' && $currentUser->skill_tier !== $sportsSession->skill_tier) {
            return back()->with('error', "Skill-Level mismatch: This match requires {$sportsSession->skill_tier} players (your profile is {$currentUser->skill_tier}).");
        }

        $booking = SessionBooking::create([
            'sports_session_id' => $sportsSession->id,
            'player_id' => $isCoach ? null : Auth::guard('player')->id(),
            'coach_id' => $isCoach ? Auth::guard('coach')->id() : null,
            'joined_as' => $joinedAs,
            'booking_ref' => 'SC-' . strtoupper(Str::random(6)),
            'amount_paid' => $sportsSession->price_per_slot,
            'payment_method' => $request->payment_method,
            'status' => 'confirmed',
        ]);

        if (($filledCount + 1) >= $sportsSession->max_players) {
            $sportsSession->update(['status' => 'full']);
        }

        return redirect()->route('client.bookings')
            ->with('success', 'Spot locked! Ref: ' . $booking->booking_ref . ' (Joined as ' . ucfirst($joinedAs) . ').');
    }

    // --- Standalone Court Rental ---

    public function showCourtBooking(Court $court)
    {
        abort_unless($court->status === 'available', 404);

        $existingRentals = CourtBooking::where('court_id', $court->id)
            ->where('status', 'confirmed')
            ->whereDate('booking_date', '>=', now()->toDateString())
            ->orderBy('booking_date')
            ->get();

        return view('client.book-court', compact('court', 'existingRentals'));
    }

    public function confirmCourtBooking(Request $request, Court $court)
    {
        $isCoach = Auth::guard('coach')->check();

        $validated = $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|string|max:20',
            'duration_hours' => 'required|integer|min:1|max:5',
            'payment_method' => 'required|string|max:50',
        ]);

        // Prevent exact duplicate slot conflict on same court/date/time
        $conflict = CourtBooking::where('court_id', $court->id)
            ->where('status', 'confirmed')
            ->whereDate('booking_date', $validated['booking_date'])
            ->where('start_time', $validated['start_time'])
            ->exists();

        if ($conflict) {
            return back()->with('error', 'That court time slot is already booked. Please choose another hour.');
        }

        $totalPrice = $court->hourly_rate * $validated['duration_hours'];

        $rental = CourtBooking::create([
            'court_id' => $court->id,
            'player_id' => $isCoach ? null : Auth::guard('player')->id(),
            'coach_id' => $isCoach ? Auth::guard('coach')->id() : null,
            'booking_ref' => 'CRT-' . strtoupper(Str::random(6)),
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'],
            'duration_hours' => $validated['duration_hours'],
            'total_price' => $totalPrice,
            'payment_method' => $validated['payment_method'],
            'status' => 'confirmed',
        ]);

        return redirect()->route('client.bookings')
            ->with('success', 'Full court reserved! Ref: ' . $rental->booking_ref . ' (' . $court->name . ').');
    }

    public function myBookings()
    {
        $bookings = $this->currentUserBookingsQuery()
            ->with(['sportsSession.court', 'sportsSession.coach', 'sportsSession.confirmedBookings.player', 'sportsSession.confirmedBookings.coach'])
            ->latest()
            ->get();

        $courtBookings = $this->currentUserCourtBookingsQuery()
            ->with('court')
            ->latest()
            ->get();

        $tournamentEntries = $this->currentUserTournamentEntriesQuery()
            ->with(['tournament.court', 'tournament.coach'])
            ->latest()
            ->get();

        return view('client.bookings', compact('bookings', 'courtBookings', 'tournamentEntries'));
    }

    public function cancelBooking(SessionBooking $booking)
    {
        $isOwner = Auth::guard('coach')->check()
            ? $booking->coach_id === Auth::guard('coach')->id()
            : $booking->player_id === Auth::guard('player')->id();

        if (! $isOwner) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        $session = $booking->sportsSession;
        if ($session && $session->status === 'full' && $session->confirmedBookings()->count() < $session->max_players) {
            $session->update(['status' => 'open']);
        }

        return redirect()->route('client.bookings')
            ->with('success', 'Booking ' . $booking->booking_ref . ' has been cancelled and the slot reopened.');
    }

    public function cancelCourtBooking(CourtBooking $courtBooking)
    {
        $isOwner = Auth::guard('coach')->check()
            ? $courtBooking->coach_id === Auth::guard('coach')->id()
            : $courtBooking->player_id === Auth::guard('player')->id();

        if (! $isOwner) {
            abort(403);
        }

        $courtBooking->update(['status' => 'cancelled']);

        return redirect()->route('client.bookings')
            ->with('success', 'Court reservation ' . $courtBooking->booking_ref . ' has been cancelled.');
    }

    // --- Self-Service Profile Editor ---

    public function editProfile()
    {
        if (Auth::guard('coach')->check()) {
            return redirect()->route('coach.profile.edit');
        }

        $isCoach = false;
        $user = $this->currentUser();

        return view('client.profile', compact('isCoach', 'user'));
    }

    public function updateProfile(Request $request)
    {
        $isCoach = Auth::guard('coach')->check();
        $user = $this->currentUser();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
                $isCoach ? 'unique:players,email' : Rule::unique('players', 'email')->ignore($user->id),
                $isCoach ? Rule::unique('coaches', 'email')->ignore($user->id) : 'unique:coaches,email',
            ],
            'phone' => 'nullable|string|max:20',
            'preferred_sport' => 'required|in:Futsal,Badminton,Volleyball',
            'skill_tier' => 'required|in:Beginner,Intermediate,Advanced,National',
            'coaching_rate' => 'nullable|numeric|min:0',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'skill_tier' => $validated['skill_tier'],
        ];

        if ($isCoach) {
            $data['sport_specialty'] = $validated['preferred_sport'];
            if (isset($validated['coaching_rate'])) {
                $data['coaching_rate'] = $validated['coaching_rate'];
            }
        } else {
            $data['preferred_sport'] = $validated['preferred_sport'];
        }

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('client.profile.edit')
            ->with('success', 'Your profile, preferred sport, and skill level have been updated!');
    }

    // --- Coach Session Hosting & Attendance Check-In ---

    public function coachSessions()
    {
        SportsSession::autoCompleteExpired();

        $coach = Auth::guard('coach')->user();
        $courts = Court::where('status', 'available')->get();
        $hostedSessions = SportsSession::with(['court', 'confirmedBookings.player', 'confirmedBookings.coach'])
            ->where('coach_id', $coach->id)
            ->latest()
            ->get();

        return view('client.coach-sessions', compact('coach', 'courts', 'hostedSessions'));
    }

    public function storeCoachSession(Request $request)
    {
        $coach = Auth::guard('coach')->user();

        if (! $coach->is_verified) {
            return redirect()->route('client.coach.sessions')
                ->with('error', 'Account pending Admin verification. Please wait for Admin approval before hosting sessions.');
        }

        $validated = $request->validate([
            'court_id' => 'required|exists:courts,id',
            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'mode' => 'required|in:Funplay,Skill-Leveled',
            'skill_tier' => 'required|in:Beginner,Intermediate,Advanced,National',
            'price_per_slot' => 'required|numeric|min:0',
            'max_players' => 'required|integer|min:2|max:30',
            'session_date' => 'required|date',
        ]);

        SportsSession::create([
            ...$validated,
            'coach_id' => $coach->id,
            'status' => 'open',
        ]);

        return redirect()->route('client.coach.sessions')
            ->with('success', 'Your coaching/match session is now live on Explore Matches!');
    }

    public function destroyCoachSession(SportsSession $sportsSession)
    {
        if ($sportsSession->coach_id !== Auth::guard('coach')->id()) {
            abort(403);
        }

        $sportsSession->delete();

        return redirect()->route('client.coach.sessions')
            ->with('success', 'Hosted session removed.');
    }

    public function toggleAttendance(SessionBooking $booking)
    {
        $coach = Auth::guard('coach')->user();

        if ($booking->sportsSession->coach_id !== $coach->id) {
            abort(403);
        }

        $booking->update(['attended' => ! $booking->attended]);

        return back()->with('success', 'Attendance updated for ' . $booking->participant_name . '.');
    }

    private function currentUser()
    {
        return Auth::guard('coach')->check()
            ? Auth::guard('coach')->user()
            : Auth::guard('player')->user();
    }

    private function currentUserBookingsQuery()
    {
        if (Auth::guard('coach')->check()) {
            return SessionBooking::where('coach_id', Auth::guard('coach')->id());
        }

        return SessionBooking::where('player_id', Auth::guard('player')->id());
    }

    private function currentUserCourtBookingsQuery()
    {
        if (Auth::guard('coach')->check()) {
            return CourtBooking::where('coach_id', Auth::guard('coach')->id());
        }

        return CourtBooking::where('player_id', Auth::guard('player')->id());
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

        if ($request->filled('entry_type')) {
            $query->where(function ($q) use ($request) {
                $q->where('entry_type', $request->entry_type)
                  ->orWhere('entry_type', 'both');
            });
        }

        $tournaments = $query->orderBy('tournament_date')->get();

        $joinedTournamentIds = $this->currentUserTournamentEntriesQuery()
            ->where('status', 'confirmed')
            ->pluck('tournament_id')
            ->toArray();

        return view('client.tournaments.index', compact('tournaments', 'joinedTournamentIds'));
    }

    public function showTournamentRegister(Tournament $tournament)
    {
        abort_unless(in_array($tournament->status, ['approved', 'full']), 404);
        $tournament->load(['court', 'coach', 'confirmedEntries']);

        $alreadyRegistered = $this->currentUserTournamentEntriesQuery()
            ->where('tournament_id', $tournament->id)
            ->where('status', 'confirmed')
            ->exists();

        return view('client.tournaments.register', compact('tournament', 'alreadyRegistered'));
    }

    public function confirmTournamentRegister(Request $request, Tournament $tournament)
    {
        abort_unless($tournament->status === 'approved', 422);

        $isCoach = Auth::guard('coach')->check();

        $alreadyRegistered = $this->currentUserTournamentEntriesQuery()
            ->where('tournament_id', $tournament->id)
            ->where('status', 'confirmed')
            ->exists();

        if ($alreadyRegistered) {
            return redirect()->route('client.bookings')
                ->with('success', 'You are already registered for this tournament.');
        }

        $filled = $tournament->confirmedEntries()->count();
        if ($filled >= $tournament->max_entries) {
            return redirect()->route('client.tournaments.index')
                ->with('error', 'Sorry, all slots for this tournament are filled.');
        }

        $allowedModes = $tournament->entry_type === 'both'
            ? ['solo', 'team']
            : [$tournament->entry_type];

        $validated = $request->validate([
            'entry_mode' => ['required', Rule::in($allowedModes)],
            'team_name' => 'required_if:entry_mode,team|nullable|string|max:120',
            'team_members' => 'nullable|string|max:1000',
            'payment_method' => 'required|string|max:50',
        ]);

        $entry = TournamentEntry::create([
            'tournament_id' => $tournament->id,
            'player_id' => $isCoach ? null : Auth::guard('player')->id(),
            'coach_id' => $isCoach ? Auth::guard('coach')->id() : null,
            'booking_ref' => 'TRN-' . strtoupper(Str::random(6)),
            'entry_mode' => $validated['entry_mode'],
            'team_name' => $validated['entry_mode'] === 'team' ? $validated['team_name'] : null,
            'team_members' => $validated['entry_mode'] === 'team' ? ($validated['team_members'] ?? null) : null,
            'amount_paid' => $tournament->entry_fee,
            'payment_method' => $validated['payment_method'],
            'status' => 'confirmed',
        ]);

        if (($filled + 1) >= $tournament->max_entries) {
            $tournament->update(['status' => 'full']);
        }

        return redirect()->route('client.bookings')
            ->with('success', 'Tournament registration confirmed! Ref: ' . $entry->booking_ref . ' (' . ucfirst($entry->entry_mode) . ').');
    }

    public function cancelTournamentEntry(TournamentEntry $entry)
    {
        $isOwner = Auth::guard('coach')->check()
            ? $entry->coach_id === Auth::guard('coach')->id()
            : $entry->player_id === Auth::guard('player')->id();

        if (! $isOwner) {
            abort(403);
        }

        $entry->update(['status' => 'cancelled']);

        $tournament = $entry->tournament;
        if ($tournament && $tournament->status === 'full' && $tournament->confirmedEntries()->count() < $tournament->max_entries) {
            $tournament->update(['status' => 'approved']);
        }

        return redirect()->route('client.bookings')
            ->with('success', 'Tournament entry ' . $entry->booking_ref . ' cancelled.');
    }

    private function currentUserTournamentEntriesQuery()
    {
        if (Auth::guard('coach')->check()) {
            return TournamentEntry::where('coach_id', Auth::guard('coach')->id());
        }

        return TournamentEntry::where('player_id', Auth::guard('player')->id());
    }
}