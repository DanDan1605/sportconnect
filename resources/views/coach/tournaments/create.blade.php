@extends('layouts.coach')

@section('title', 'Propose Tournament')
@section('header', 'Propose New Tournament')

@section('content')
    <div class="max-w-3xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm">
        @if (! $coach->is_verified)
            <div class="p-5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 text-sm space-y-2">
                <p class="font-bold">Account Verification Required</p>
                <p class="text-xs">Only Admin-verified coaches can propose tournaments. Please wait for Admin approval or add your credentials on your profile page.</p>
                <a href="{{ route('coach.profile.edit') }}" class="inline-block mt-2 px-4 py-2 bg-amber-600 text-white rounded-lg text-xs font-bold">
                    Go to Profile & Credentials
                </a>
            </div>
        @else
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">
                All tournament proposals start as <strong>Pending Admin Approval</strong> and stay hidden from players until verified by an Admin.
            </p>

            <form method="POST" action="{{ route('coach.tournaments.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Tournament Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., Selangor Amateur Badminton Cup 2027" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Partner Court / Venue</label>
                        <select name="court_id" required class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                            @foreach ($courts as $court)
                                <option value="{{ $court->id }}">{{ $court->name }} ({{ $court->sport_type }} - {{ $court->state }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Tournament Date & Kickoff</label>
                        <input type="datetime-local" name="tournament_date" value="{{ old('tournament_date') }}" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @error('tournament_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Competition Format</label>
                        <select name="format" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                            @foreach (['Knockout', 'Round Robin', 'League'] as $fmt)
                                <option value="{{ $fmt }}">{{ $fmt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Entry Mode Allowed</label>
                        <select id="entry_type" name="entry_type" onchange="toggleTeamSize()" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                            <option value="both" selected>Both Solo & Team</option>
                            <option value="team">Team Only</option>
                            <option value="solo">Solo Only</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Skill Tier</label>
                        <select name="skill_tier" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                            @foreach (['Open', 'Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                                <option value="{{ $tier }}">{{ $tier }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Entry Fee (RM)</label>
                        <input type="number" step="0.01" name="entry_fee" value="{{ old('entry_fee', '50.00') }}" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Prize Pool (RM)</label>
                        <input type="number" step="0.01" name="prize_pool" value="{{ old('prize_pool', '1000.00') }}"
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Max Entries / Teams</label>
                        <input type="number" name="max_entries" value="{{ old('max_entries', 16) }}" min="2" max="64" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>
                    <div id="team-size-wrap">
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Players / Team</label>
                        <input type="number" name="team_size" value="{{ old('team_size', 5) }}" min="2" max="20"
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Rules & Notes</label>
                    <textarea name="rules" rows="4" placeholder="Match duration, scoring rules, check-in time, jersey notes..."
                              class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">{{ old('rules') }}</textarea>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-extrabold text-sm rounded-xl">
                        Submit for Admin Approval
                    </button>
                    <a href="{{ route('coach.tournaments.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-semibold rounded-xl">
                        Cancel
                    </a>
                </div>
            </form>
        @endif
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