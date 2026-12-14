<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Court;
use App\Models\CourtBooking;
use App\Models\SessionBooking;
use App\Models\SportsSession;
use Illuminate\Http\Request;

class SportsSessionController extends Controller
{
    public function index()
    {
        SportsSession::autoCompleteExpired();

        $sessions = SportsSession::with(['court', 'coach', 'confirmedBookings.player', 'confirmedBookings.coach'])
            ->latest()
            ->get();

        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $courts = Court::where('status', 'available')->get();
        $coaches = Coach::all();

        return view('admin.sessions.create', compact('courts', 'coaches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'court_id' => 'required|exists:courts,id',
            'coach_id' => 'nullable|exists:coaches,id',
            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'mode' => 'required|in:Funplay,Skill-Leveled',
            'skill_tier' => 'required|in:Beginner,Intermediate,Advanced,National',
            'price_per_slot' => 'required|numeric|min:0',
            'max_players' => 'required|integer|min:2|max:30',
            'session_date' => 'required|date',
            'status' => 'required|in:open,full,completed',
        ]);

        SportsSession::create($validated);

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Match / Coaching session created.');
    }

    public function edit(SportsSession $session)
    {
        $courts = Court::all();
        $coaches = Coach::all();

        return view('admin.sessions.edit', compact('session', 'courts', 'coaches'));
    }

    public function update(Request $request, SportsSession $session)
    {
        $validated = $request->validate([
            'court_id' => 'required|exists:courts,id',
            'coach_id' => 'nullable|exists:coaches,id',
            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'mode' => 'required|in:Funplay,Skill-Leveled',
            'skill_tier' => 'required|in:Beginner,Intermediate,Advanced,National',
            'price_per_slot' => 'required|numeric|min:0',
            'max_players' => 'required|integer|min:2|max:30',
            'session_date' => 'required|date',
            'status' => 'required|in:open,full,completed',
        ]);

        $session->update($validated);

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Session updated successfully.');
    }

    public function destroy(SportsSession $session)
    {
        $session->delete();

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Session deleted successfully.');
    }

    public function bookings()
    {
        $bookings = SessionBooking::with(['sportsSession.court', 'player', 'coach'])
            ->latest()
            ->get();

        $courtBookings = CourtBooking::with(['court', 'player', 'coach'])
            ->latest()
            ->get();

        return view('admin.bookings.index', compact('bookings', 'courtBookings'));
    }

    public function toggleAttendance(SessionBooking $booking)
    {
        $booking->update(['attended' => ! $booking->attended]);

        return back()->with('success', 'Attendance status updated for ' . $booking->participant_name . '.');
    }
}