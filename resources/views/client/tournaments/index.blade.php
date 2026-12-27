@extends('layouts.client')

@section('title', 'Tournaments')

@section('content')
    <div class="bg-gradient-to-r from-slate-900 to-amber-900 rounded-2xl p-8 text-white mb-8 shadow-md">
        <span class="px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 text-xs font-semibold uppercase tracking-wide">
            Admin-Verified Competitions
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold mt-3">KL & Selangor Tournaments</h1>
        <p class="text-slate-300 text-sm mt-2 max-w-2xl">
            Every tournament listed here is organized by a verified coach and reviewed by our Admin team. Register solo or bring your squad.
        </p>

        <form method="GET" action="{{ route('client.tournaments.index') }}" class="mt-6 grid grid-cols-1 sm:grid-cols-4 gap-3 bg-white/10 p-3 rounded-xl">
            <select name="sport_type" class="rounded-lg border-0 text-slate-800 text-sm">
                <option value="">All Sports</option>
                @foreach (['Futsal', 'Badminton', 'Volleyball'] as $sport)
                    <option value="{{ $sport }}" {{ request('sport_type') === $sport ? 'selected' : '' }}>{{ $sport }}</option>
                @endforeach
            </select>
            <select name="state" class="rounded-lg border-0 text-slate-800 text-sm">
                <option value="">All States</option>
                <option value="Kuala Lumpur" {{ request('state') === 'Kuala Lumpur' ? 'selected' : '' }}>Kuala Lumpur</option>
                <option value="Selangor" {{ request('state') === 'Selangor' ? 'selected' : '' }}>Selangor</option>
            </select>
            <select name="entry_type" class="rounded-lg border-0 text-slate-800 text-sm">
                <option value="">Solo & Team</option>
                <option value="solo" {{ request('entry_type') === 'solo' ? 'selected' : '' }}>Solo Eligible</option>
                <option value="team" {{ request('entry_type') === 'team' ? 'selected' : '' }}>Team Eligible</option>
            </select>
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-extrabold text-sm rounded-lg py-2">
                Filter
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($tournaments as $tournament)
            @php
                $filled = $tournament->confirmedEntries->count();
                $isFull = $tournament->status === 'full' || $filled >= $tournament->max_entries;
                $alreadyJoined = in_array($tournament->id, $joinedTournamentIds);
            @endphp

            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                            {{ $tournament->format }} &bull; {{ $tournament->entry_type_label }}
                        </span>
                        <span class="text-xs font-semibold text-slate-500">{{ $tournament->court->sport_type }} &bull; {{ $tournament->skill_tier }}</span>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $tournament->title }}</h3>
                    <p class="text-sm font-medium text-emerald-700 dark:text-emerald-400 mt-1">
                        {{ $tournament->court->name }} ({{ $tournament->court->state }})
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        {{ $tournament->tournament_date->format('D, d M Y • h:i A') }} &bull; Organized by {{ $tournament->coach->name }}
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-2 text-xs bg-slate-50 dark:bg-slate-800/60 p-3 rounded-lg">
                        <div>
                            <span class="text-slate-400 block">Prize Pool</span>
                            <span class="font-extrabold text-amber-600 dark:text-amber-400">RM {{ number_format($tournament->prize_pool, 2) }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Slots Taken</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $filled }} / {{ $tournament->max_entries }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 block">Entry Fee</span>
                        <span class="text-lg font-extrabold text-slate-900 dark:text-white">RM {{ number_format($tournament->entry_fee, 2) }}</span>
                    </div>

                    @if ($alreadyJoined)
                        <a href="{{ route('client.bookings') }}" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-emerald-700 dark:text-emerald-400 text-xs font-bold rounded-lg">
                            Registered ✓
                        </a>
                    @elseif ($isFull)
                        <span class="px-4 py-2 bg-rose-100 text-rose-700 text-xs font-bold rounded-lg">Full</span>
                    @else
                        <a href="{{ route('client.tournaments.register', $tournament) }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
                            Register Now
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-10 text-center text-slate-400">
                No approved tournaments are open right now.
            </div>
        @endforelse
    </div>
@endsection