@extends('layouts.coach')

@section('title', 'Edit Tournament Proposal')
@section('header', 'Edit & Resubmit Proposal')

@section('content')
    <div class="max-w-3xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm">
        @if ($tournament->status === 'rejected' && $tournament->admin_feedback)
            <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-800 dark:text-rose-300">
                <strong class="block mb-1">Admin Rejection Reason:</strong>
                {{ $tournament->admin_feedback }}
            </div>
        @endif

        <form method="POST" action="{{ route('coach.tournaments.update', $tournament) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Tournament Title</label>
                <input type="text" name="title" value="{{ old('title', $tournament->title) }}" required
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Partner Court</label>
                    <select name="court_id" required class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach ($courts as $court)
                            <option value="{{ $court->id }}" {{ $tournament->court_id == $court->id ? 'selected' : '' }}>
                                {{ $court->name }} ({{ $court->sport_type }} - {{ $court->state }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Date & Kickoff</label>
                    <input type="datetime-local" name="tournament_date" value="{{ old('tournament_date', $tournament->tournament_date->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Format</label>
                    <select name="format" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach (['Knockout', 'Round Robin', 'League'] as $fmt)
                            <option value="{{ $fmt }}" {{ $tournament->format === $fmt ? 'selected' : '' }}>{{ $fmt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Entry Mode</label>
                    <select id="entry_type" name="entry_type" onchange="toggleTeamSize()" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        <option value="both" {{ $tournament->entry_type === 'both' ? 'selected' : '' }}>Both Solo & Team</option>
                        <option value="team" {{ $tournament->entry_type === 'team' ? 'selected' : '' }}>Team Only</option>
                        <option value="solo" {{ $tournament->entry_type === 'solo' ? 'selected' : '' }}>Solo Only</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Skill Tier</label>
                    <select name="skill_tier" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach (['Open', 'Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                            <option value="{{ $tier }}" {{ $tournament->skill_tier === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Entry Fee (RM)</label>
                    <input type="number" step="0.01" name="entry_fee" value="{{ old('entry_fee', $tournament->entry_fee) }}" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Prize Pool (RM)</label>
                    <input type="number" step="0.01" name="prize_pool" value="{{ old('prize_pool', $tournament->prize_pool) }}"
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Max Entries</label>
                    <input type="number" name="max_entries" value="{{ old('max_entries', $tournament->max_entries) }}" min="2" max="64" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
                <div id="team-size-wrap">
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Players / Team</label>
                    <input type="number" name="team_size" value="{{ old('team_size', $tournament->team_size) }}" min="2" max="20"
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Rules & Notes</label>
                <textarea name="rules" rows="4" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">{{ old('rules', $tournament->rules) }}</textarea>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-extrabold text-sm rounded-xl">
                    Save & Resubmit for Approval
                </button>
                <a href="{{ route('coach.tournaments.show', $tournament) }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-semibold rounded-xl">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        function toggleTeamSize() {
            const val = document.getElementById('entry_type')?.value;
            const wrap = document.getElementById('team-size-wrap');
            if (wrap) wrap.classList.toggle('hidden', val === 'solo');
        }
        toggleTeamSize();
    </script>
@endsection