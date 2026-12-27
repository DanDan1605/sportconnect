<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTournamentController extends Controller
{
    public function index(Request $request)
    {
        Tournament::autoCompleteExpired();

        $status = $request->get('status', 'all');

        $query = Tournament::with(['court', 'coach', 'verifier', 'confirmedEntries']);
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $tournaments = $query->orderByRaw("FIELD(status, 'pending', 'approved', 'full', 'rejected', 'completed')")
            ->latest()
            ->get();

        $counts = [
            'all' => Tournament::count(),
            'pending' => Tournament::where('status', 'pending')->count(),
            'approved' => Tournament::whereIn('status', ['approved', 'full'])->count(),
            'rejected' => Tournament::where('status', 'rejected')->count(),
        ];

        return view('admin.tournaments.index', compact('tournaments', 'status', 'counts'));
    }

    public function approve(Tournament $tournament)
    {
        $tournament->update([
            'status' => 'approved',
            'admin_feedback' => null,
            'verified_by' => Auth::guard('web')->id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Tournament '{$tournament->title}' approved and published live!");
    }

    public function reject(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'admin_feedback' => 'required|string|max:1000',
        ]);

        $tournament->update([
            'status' => 'rejected',
            'admin_feedback' => $validated['admin_feedback'],
            'verified_by' => Auth::guard('web')->id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Tournament '{$tournament->title}' rejected with feedback sent to the coach.");
    }
}