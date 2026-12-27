@extends('layouts.coach')

@section('title', 'Coach Dashboard')
@section('header', 'Welcome back, ' . $coach->name)

@section('content')
    @if (! $coach->is_verified)
        <div class="mb-6 p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-amber-900 dark:text-amber-300">Account Pending Admin Verification</h2>
                <p class="text-xs text-amber-800 dark:text-amber-400 mt-1">
                    Add your coaching bio or optional certificate so the Admin can review and verify your account to unlock hosting and tournaments.
                </p>
            </div>
            <a href="{{ route('coach.profile.edit') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg">
                Update Credentials &rarr;
            </a>
        </div>
    @endif

    <!-- Quick Actions -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500 dark:text-slate-400">Manage your coaching clinics, tournament proposals, and on-court check-ins from one place.</p>
        <div class="flex items-center gap-3">
            <a href="{{ route('coach.sessions.create') }}" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 text-xs font-extrabold rounded-xl transition">
                + Host Session
            </a>
            <a href="{{ route('coach.tournaments.create') }}" class="px-4 py-2.5 bg-slate-900 dark:bg-emerald-600 hover:bg-slate-800 dark:hover:bg-emerald-500 text-white text-xs font-extrabold rounded-xl transition">
                + Propose Tournament
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
            <p class="text-xs uppercase font-semibold text-slate-400">Total Collected</p>
            <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">RM {{ number_format($totalRevenue, 2) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Sessions + Tournaments</p>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
            <p class="text-xs uppercase font-semibold text-slate-400">Active Sessions</p>
            <p class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $activeSessionsCount }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Open or full</p>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
            <p class="text-xs uppercase font-semibold text-slate-400">Live Tournaments</p>
            <p class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $liveTournamentsCount }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Admin approved</p>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
            <p class="text-xs uppercase font-semibold text-slate-400">Pending Approvals</p>
            <p class="text-2xl font-extrabold {{ $rejectedTournamentsCount > 0 ? 'text-rose-600' : 'text-amber-500' }} mt-1">{{ $pendingTournamentsCount }}</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ $rejectedTournamentsCount > 0 ? $rejectedTournamentsCount . ' rejected needing edits' : 'Awaiting Admin review' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Sessions -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <h2 class="font-bold text-slate-900 dark:text-white text-sm">Upcoming Sessions</h2>
                <a href="{{ route('coach.sessions.index') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">View all &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($upcomingSessions as $session)
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $session->title }}</p>
                            <p class="text-xs text-slate-400">{{ $session->court->name }} &bull; {{ $session->session_date->format('d M, h:i A') }}</p>
                        </div>
                        <a href="{{ route('coach.sessions.show', $session) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs font-semibold hover:bg-amber-100 dark:hover:bg-amber-900/40">
                            Manage ({{ $session->confirmedBookings->count() }}/{{ $session->max_players }})
                        </a>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-xs text-slate-400">No upcoming sessions yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Tournaments -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <h2 class="font-bold text-slate-900 dark:text-white text-sm">Recent Tournament Proposals</h2>
                <a href="{{ route('coach.tournaments.index') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">View all &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($recentTournaments as $tournament)
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $tournament->title }}</p>
                            <p class="text-xs text-slate-400">{{ $tournament->court->name }} &bull; {{ $tournament->tournament_date->format('d M Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full uppercase
                                {{ match($tournament->status) {
                                    'approved', 'full' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                                    'rejected' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                                    'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                                    default => 'bg-slate-200 text-slate-700',
                                } }}">
                                {{ $tournament->status }}
                            </span>
                            <a href="{{ route('coach.tournaments.show', $tournament) }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Open</a>
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-xs text-slate-400">No tournament proposals submitted yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection