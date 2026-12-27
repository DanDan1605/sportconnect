<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\SessionBooking;
use App\Models\SportsSession;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CoachPortalController extends Controller
{
    public function dashboard()
    {
        SportsSession::autoCompleteExpired();
        Tournament::autoCompleteExpired();

        $coach = Auth::guard('coach')->user();

        $sessions = SportsSession::with(['court', 'confirmedBookings'])
            ->where('coach_id', $coach->id)
            ->orderBy('session_date')
            ->get();

        $tournaments = Tournament::with(['court', 'confirmedEntries'])
            ->where('coach_id', $coach->id)
            ->latest()
            ->get();

        $sessionRevenue = $sessions->sum(fn ($s) => $s->confirmedBookings->sum('amount_paid'));
        $tournamentRevenue = $tournaments->sum(fn ($t) => $t->confirmedEntries->sum('amount_paid'));

        return view('coach.dashboard', [
            'coach' => $coach,
            'totalRevenue' => $sessionRevenue + $tournamentRevenue,
            'activeSessionsCount' => $sessions->whereIn('status', ['open', 'full'])->count(),
            'liveTournamentsCount' => $tournaments->whereIn('status', ['approved', 'full'])->count(),
            'pendingTournamentsCount' => $tournaments->where('status', 'pending')->count(),
            'rejectedTournamentsCount' => $tournaments->where('status', 'rejected')->count(),
            'upcomingSessions' => $sessions->whereIn('status', ['open', 'full'])->take(4),
            'recentTournaments' => $tournaments->take(4),
        ]);
    }

    // --- Sessions ---

    public function sessions(Request $request)
    {
        SportsSession::autoCompleteExpired();

        $coach = Auth::guard('coach')->user();
        $tab = $request->get('tab', 'upcoming');

        $query = SportsSession::with(['court', 'confirmedBookings'])
            ->where('coach_id', $coach->id);

        match ($tab) {
            'full' => $query->where('status', 'full'),
            'completed' => $query->where('status', 'completed'),
            default => $query->where('status', 'open'),
        };

        $sessions = $query->orderBy('session_date', $tab === 'completed' ? 'desc' : 'asc')->get();

        $counts = [
            'upcoming' => SportsSession::where('coach_id', $coach->id)->where('status', 'open')->count(),
            'full' => SportsSession::where('coach_id', $coach->id)->where('status', 'full')->count(),
            'completed' => SportsSession::where('coach_id', $coach->id)->where('status', 'completed')->count(),
        ];

        return view('coach.sessions.index', compact('coach', 'sessions', 'tab', 'counts'));
    }

    public function createSession()
    {
        $coach = Auth::guard('coach')->user();
        $courts = Court::where('status', 'available')->get();

        return view('coach.sessions.create', compact('coach', 'courts'));
    }

    public function storeSession(Request $request)
    {
        $coach = Auth::guard('coach')->user();

        if (! $coach->is_verified) {
            return redirect()->route('coach.profile.edit')
                ->with('error', 'Your coach account is pending Admin verification. Upload your credentials below or wait for Admin approval before hosting.');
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

        $session = SportsSession::create([
            ...$validated,
            'coach_id' => $coach->id,
            'status' => 'open',
        ]);

        return redirect()->route('coach.sessions.show', $session)
            ->with('success', 'Session published! It is now live on Explore Matches.');
    }

    public function showSession(SportsSession $sportsSession)
    {
        $this->authorizeSessionOwner($sportsSession);
        SportsSession::autoCompleteExpired();

        $sportsSession->load(['court', 'confirmedBookings.player', 'confirmedBookings.coach']);

        return view('coach.sessions.show', ['session' => $sportsSession]);
    }

    public function destroySession(SportsSession $sportsSession)
    {
        $this->authorizeSessionOwner($sportsSession);

        if ($sportsSession->confirmedBookings()->exists()) {
            return back()->with('error', 'Cannot delete a session that already has confirmed paid players.');
        }

        $sportsSession->delete();

        return redirect()->route('coach.sessions.index')
            ->with('success', 'Hosted session deleted.');
    }

    public function toggleAttendance(SessionBooking $booking)
    {
        $this->authorizeSessionOwner($booking->sportsSession);

        $booking->update(['attended' => ! $booking->attended]);

        return back()->with('success', 'Attendance updated for ' . $booking->participant_name . '.');
    }

    // --- Tournaments (Coach -> Admin Verification Lifecycle) ---

    public function tournaments()
    {
        Tournament::autoCompleteExpired();

        $coach = Auth::guard('coach')->user();
        $tournaments = Tournament::with(['court', 'confirmedEntries', 'verifier'])
            ->where('coach_id', $coach->id)
            ->latest()
            ->get();

        return view('coach.tournaments.index', compact('coach', 'tournaments'));
    }

    public function createTournament()
    {
        $coach = Auth::guard('coach')->user();
        $courts = Court::where('status', 'available')->get();

        return view('coach.tournaments.create', compact('coach', 'courts'));
    }

    public function storeTournament(Request $request)
    {
        $coach = Auth::guard('coach')->user();

        if (! $coach->is_verified) {
            return redirect()->route('coach.profile.edit')
                ->with('error', 'Only Admin-verified coaches can propose tournaments. Please wait for account verification first.');
        }

        $validated = $this->validateTournament($request);

        $tournament = Tournament::create([
            ...$validated,
            'coach_id' => $coach->id,
            'status' => 'pending',
        ]);

        $conflicts = $tournament->venue_conflicts;
        $message = 'Tournament proposal submitted! Waiting for Admin review before going live.';
        if (count($conflicts) > 0) {
            $message .= ' Note: Possible date conflict flagged for Admin review (' . implode('; ', $conflicts) . ').';
        }

        return redirect()->route('coach.tournaments.show', $tournament)
            ->with('success', $message);
    }

    public function showTournament(Tournament $tournament)
    {
        $this->authorizeTournamentOwner($tournament);
        Tournament::autoCompleteExpired();

        $tournament->load(['court', 'verifier', 'confirmedEntries.player', 'confirmedEntries.coach']);

        return view('coach.tournaments.show', compact('tournament'));
    }

    public function editTournament(Tournament $tournament)
    {
        $this->authorizeTournamentOwner($tournament);

        if (! in_array($tournament->status, ['pending', 'rejected'])) {
            return redirect()->route('coach.tournaments.show', $tournament)
                ->with('error', 'Approved or completed tournaments cannot be edited.');
        }

        $courts = Court::where('status', 'available')->get();

        return view('coach.tournaments.edit', compact('tournament', 'courts'));
    }

    public function updateTournament(Request $request, Tournament $tournament)
    {
        $this->authorizeTournamentOwner($tournament);

        if (! in_array($tournament->status, ['pending', 'rejected'])) {
            return redirect()->route('coach.tournaments.show', $tournament)
                ->with('error', 'Approved or completed tournaments cannot be edited.');
        }

        $validated = $this->validateTournament($request);

        $tournament->update([
            ...$validated,
            'status' => 'pending',
            'admin_feedback' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        return redirect()->route('coach.tournaments.show', $tournament)
            ->with('success', 'Proposal updated and resubmitted for Admin approval.');
    }

    public function destroyTournament(Tournament $tournament)
    {
        $this->authorizeTournamentOwner($tournament);

        if ($tournament->confirmedEntries()->exists()) {
            return back()->with('error', 'Cannot delete a tournament that already has confirmed entries.');
        }

        $tournament->delete();

        return redirect()->route('coach.tournaments.index')
            ->with('success', 'Tournament proposal removed.');
    }

    // --- Coach Profile & Optional Certificate Upload ---

    public function editProfile()
    {
        $coach = Auth::guard('coach')->user();

        return view('coach.profile', compact('coach'));
    }

    public function updateProfile(Request $request)
    {
        $coach = Auth::guard('coach')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
                'unique:players,email',
                Rule::unique('coaches', 'email')->ignore($coach->id),
            ],
            'phone' => 'nullable|string|max:20',
            'sport_specialty' => 'required|in:Futsal,Badminton,Volleyball',
            'skill_tier' => 'required|in:Beginner,Intermediate,Advanced,National',
            'coaching_rate' => 'required|numeric|min:0',
            'certification_note' => 'nullable|string|max:1000',
            'certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'sport_specialty' => $validated['sport_specialty'],
            'skill_tier' => $validated['skill_tier'],
            'coaching_rate' => $validated['coaching_rate'],
            'certification_note' => $validated['certification_note'] ?? null,
        ];

        if ($request->hasFile('certificate')) {
            if ($coach->certificate_path) {
                Storage::disk('public')->delete($coach->certificate_path);
            }
            $data['certificate_path'] = $request->file('certificate')->store('certificates', 'public');
        }

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $coach->update($data);

        return redirect()->route('coach.profile.edit')
            ->with('success', 'Coach profile and credentials saved successfully.');
    }

    private function validateTournament(Request $request): array
    {
        $validated = $request->validate([
            'court_id' => 'required|exists:courts,id',
            'title' => 'required|string|max:255',
            'format' => 'required|in:Knockout,Round Robin,League',
            'entry_type' => 'required|in:solo,team,both',
            'skill_tier' => 'required|in:Open,Beginner,Intermediate,Advanced,National',
            'entry_fee' => 'required|numeric|min:0',
            'prize_pool' => 'nullable|numeric|min:0',
            'max_entries' => 'required|integer|min:2|max:64',
            'team_size' => 'nullable|integer|min:2|max:20',
            'tournament_date' => 'required|date|after:now',
            'rules' => 'nullable|string|max:2000',
        ]);

        $validated['prize_pool'] = $validated['prize_pool'] ?? 0;
        if ($validated['entry_type'] === 'solo') {
            $validated['team_size'] = null;
        }

        return $validated;
    }

    private function authorizeSessionOwner(SportsSession $session): void
    {
        if ($session->coach_id !== Auth::guard('coach')->id()) {
            abort(403);
        }
    }

    private function authorizeTournamentOwner(Tournament $tournament): void
    {
        if ($tournament->coach_id !== Auth::guard('coach')->id()) {
            abort(403);
        }
    }
}