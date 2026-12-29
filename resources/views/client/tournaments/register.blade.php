@extends('layouts.client')

@section('title', 'Register Tournament')

@section('content')
    <div class="max-w-2xl mx-auto bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="bg-amber-500 px-6 py-4 text-slate-900">
            <span class="text-xs uppercase font-bold tracking-wide">Tournament Registration</span>
            <h1 class="text-xl font-extrabold mt-0.5">{{ $tournament->title }}</h1>
        </div>

        <div class="p-8">
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">
                {{ $tournament->court->name }} ({{ $tournament->court->sport_type }}) &bull; {{ $tournament->tournament_date->format('D, d M Y • h:i A') }}
                &bull; Format: <strong>{{ $tournament->format }}</strong>

                <<button type="button"
                    onclick="openNearbyMedical({{ $tournament->court->id }}, @js($tournament->court->name))"
                    class="ml-1 text-rose-600 dark:text-rose-400 hover:underline font-semibold">
                    &bull; + Nearby Medical
                </button>
            </p>

            @if ($tournament->rules)
                <div class="mb-6 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 whitespace-pre-line">
                    <strong class="block text-slate-800 dark:text-white mb-1">Tournament Rules</strong>
                    {{ $tournament->rules }}
                </div>
            @endif

            <form method="POST" action="{{ route('client.tournaments.confirm', $tournament) }}" class="space-y-5">
                @csrf

                <!-- Solo vs Team Choice -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-2">Registration Mode</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if (in_array($tournament->entry_type, ['solo', 'both']))
                            <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer">
                                <input type="radio" name="entry_mode" value="solo" onchange="toggleEntryMode()"
                                       {{ old('entry_mode', $tournament->entry_type === 'team' ? 'team' : 'solo') === 'solo' ? 'checked' : '' }}
                                       class="mt-0.5 text-emerald-600">
                                <div>
                                    <span class="text-sm font-bold text-slate-800 dark:text-white block">Register Solo</span>
                                    <span class="text-xs text-slate-500">Enter individually under your name</span>
                                </div>
                            </label>
                        @endif

                        @if (in_array($tournament->entry_type, ['team', 'both']))
                            <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer">
                                <input type="radio" name="entry_mode" value="team" onchange="toggleEntryMode()"
                                       {{ old('entry_mode', $tournament->entry_type === 'team' ? 'team' : '') === 'team' ? 'checked' : '' }}
                                       class="mt-0.5 text-emerald-600">
                                <div>
                                    <span class="text-sm font-bold text-slate-800 dark:text-white block">Register a Team</span>
                                    <span class="text-xs text-slate-500">
                                        {{ $tournament->team_size ? 'Up to ' . $tournament->team_size . ' players per team' : 'Fill your team name & roster' }}
                                    </span>
                                </div>
                            </label>
                        @endif
                    </div>
                </div>

                <!-- Team Details (Shown only when Team is selected) -->
                <div id="team-fields" class="hidden space-y-4 p-4 rounded-xl bg-purple-50/70 dark:bg-purple-950/30 border border-purple-200 dark:border-purple-800">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Team Name *</label>
                        <input type="text" id="team_name" name="team_name" value="{{ old('team_name') }}" placeholder="e.g., Bangsar Thunder FC"
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">
                        @error('team_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Team Members (Comma-separated, Optional)</label>
                        <textarea name="team_members" rows="2" placeholder="e.g., Ali, Amirul, Hakim, Faris, Danial"
                                  class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">{{ old('team_members') }}</textarea>
                    </div>
                </div>

                <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-5 space-y-3 text-sm border border-slate-200 dark:border-slate-700">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">
                            <option value="FPX Online Banking">FPX Online Banking</option>
                            <option value="Touch 'n Go eWallet">Touch 'n Go eWallet</option>
                            <option value="DuitNow QR">DuitNow QR</option>
                        </select>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex justify-between text-base">
                        <span class="font-bold">Entry Fee</span>
                        <span class="font-extrabold text-emerald-600 dark:text-emerald-400">RM {{ number_format($tournament->entry_fee, 2) }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="flex-1 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl">
                        Pay RM {{ number_format($tournament->entry_fee, 2) }} & Confirm Entry
                    </button>
                    <a href="{{ route('client.tournaments.index') }}" class="px-5 py-3 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-sm rounded-xl">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleEntryMode() {
            const selected = document.querySelector('input[name="entry_mode"]:checked')?.value;
            const teamFields = document.getElementById('team-fields');
            const teamNameInput = document.getElementById('team_name');
            const isTeam = selected === 'team';
            teamFields.classList.toggle('hidden', !isTeam);
            if (teamNameInput) teamNameInput.required = isTeam;
        }
        toggleEntryMode();
    </script>
@endsection