@extends('layouts.client')

@section('title', 'Confirm Slot Reservation')

@section('content')
    <div class="max-w-2xl mx-auto bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="bg-amber-50 dark:bg-amber-950/50 border-b border-amber-200 dark:border-amber-800 px-6 py-3 flex items-center justify-between">
            <span class="text-xs font-bold text-amber-800 dark:text-amber-300 uppercase tracking-wide">
                Pay-First Spot Hold Active
            </span>
            <span id="hold-timer" class="text-sm font-mono font-extrabold text-amber-900 dark:text-amber-200">10:00</span>
        </div>

        <div class="p-8">
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $sportsSession->title }}</h1>
            <p class="text-sm text-emerald-700 dark:text-emerald-400 font-semibold mt-1">{{ $sportsSession->court->name }} ({{ $sportsSession->court->state }})</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $sportsSession->address }}</p>
            <div class="mt-2 flex items-center gap-3 text-xs">
                <a href="{{ $sportsSession->court->google_maps_url }}" target="_blank" class="text-sky-600 dark:text-sky-400 hover:underline font-semibold">Google Maps &nearr;</a>
                <button type="button"
                    onclick="openNearbyMedical({{ $court->id }}, @js($court->name))"
                    class="text-rose-600 dark:text-rose-400 hover:underline font-semibold">
                    + Nearby Medical
                </button>
                <a href="{{ $sportsSession->court->waze_url }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">Waze &nearr;</a>
            </div>

            <!-- Skill-Tier Eligibility Banner -->
            @if ($sportsSession->mode === 'Skill-Leveled')
                <div class="mt-4 p-3.5 rounded-xl border text-xs {{ $tierMatches || $isCoach ? 'bg-emerald-50/70 border-emerald-200 text-emerald-800 dark:bg-emerald-950/30 dark:border-emerald-800 dark:text-emerald-300' : 'bg-rose-50 border-rose-200 text-rose-800 dark:bg-rose-950/40 dark:border-rose-800 dark:text-rose-300' }}">
                    <strong>Skill-Leveled Verification:</strong>
                    Session requires <strong>{{ $sportsSession->skill_tier }}</strong> level. Your profile level is <strong>{{ $currentUser->skill_tier }}</strong>.
                    @if (! $tierMatches && ! $isCoach)
                        <a href="{{ route('client.profile.edit') }}" class="underline font-bold ml-1">Update your profile tier &rarr;</a>
                    @endif
                </div>
            @endif

            <!-- Current Confirmed Roster -->
            <div class="mt-5 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-2">
                    Currently Joined ({{ $sportsSession->confirmedBookings->count() }} / {{ $sportsSession->max_players }})
                </p>
                <div class="flex flex-wrap gap-1.5">
                    @forelse ($sportsSession->confirmedBookings as $booking)
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $booking->joined_as === 'coach' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700' }}">
                            {{ $booking->participant_name }} ({{ ucfirst($booking->joined_as) }})
                        </span>
                    @empty
                        <span class="text-xs text-slate-400">No participants locked in yet.</span>
                    @endforelse
                </div>
            </div>

            <form method="POST" action="{{ route('client.sessions.confirm', $sportsSession) }}" class="mt-6 space-y-5">
                @csrf

                <!-- Coach Participation Role Selector -->
                @if ($isCoach)
                    <div class="p-4 rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50/70 dark:bg-blue-950/30">
                        <label class="block text-xs font-bold uppercase tracking-wide text-blue-900 dark:text-blue-300 mb-2">
                            Coach Participation Option (Payment Still Required to Lock Spot)
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex items-start gap-2.5 p-3 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer {{ ! $tierMatches && $sportsSession->mode === 'Skill-Leveled' ? 'opacity-60' : '' }}">
                                <input type="radio" name="joined_as" value="player" {{ $tierMatches ? 'checked' : 'disabled' }} class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <span class="text-sm font-bold text-slate-800 dark:text-white block">Join as Player</span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $tierMatches ? 'Matches session skill tier' : 'Requires ' . $sportsSession->skill_tier . ' tier' }}
                                    </span>
                                </div>
                            </label>

                            @if ($sportsSession->mode === 'Skill-Leveled')
                                <label class="flex items-start gap-2.5 p-3 rounded-lg bg-white dark:bg-slate-900 border border-amber-300 dark:border-amber-700 cursor-pointer">
                                    <input type="radio" name="joined_as" value="coach" {{ ! $tierMatches ? 'checked' : '' }} class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                                    <div>
                                        <span class="text-sm font-bold text-amber-700 dark:text-amber-400 block">Join as Coach</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Enabled for {{ $sportsSession->skill_tier }} tiered games</span>
                                    </div>
                                </label>
                            @else
                                <div class="flex items-start gap-2.5 p-3 rounded-lg bg-slate-100 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 opacity-60">
                                    <input type="radio" disabled class="mt-0.5">
                                    <div>
                                        <span class="text-sm font-bold text-slate-500 block">Join as Coach</span>
                                        <span class="text-xs text-slate-400">Only available for Skill-Leveled tiered games</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <input type="hidden" name="joined_as" value="player">
                @endif

                <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-5 space-y-3 text-sm border border-slate-200 dark:border-slate-700">
                    <div class="flex justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Match Mode & Tier</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $sportsSession->mode }} ({{ $sportsSession->skill_tier }})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Date & Time</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $sportsSession->session_date->format('d M Y, h:i A') }}</span>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Select Payment Method</label>
                        <select name="payment_method" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">
                            <option value="FPX Online Banking">FPX Online Banking (Maybank2u / CIMB Clicks)</option>
                            <option value="Touch 'n Go eWallet">Touch 'n Go eWallet</option>
                            <option value="DuitNow QR">DuitNow QR</option>
                        </select>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex justify-between text-base">
                        <span class="font-bold text-slate-800 dark:text-white">Total Payable to Lock Spot</span>
                        <span class="font-extrabold text-emerald-600 dark:text-emerald-400">RM {{ number_format($sportsSession->price_per_slot, 2) }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" {{ (! $tierMatches && ! $isCoach) ? 'disabled' : '' }}
                            class="flex-1 py-3 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-bold text-sm rounded-xl shadow-sm transition">
                        Pay RM {{ number_format($sportsSession->price_per_slot, 2) }} & Lock Spot
                    </button>
                    <a href="{{ route('client.explore') }}" class="px-5 py-3 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-semibold text-sm rounded-xl">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let seconds = 600;
        const timerEl = document.getElementById('hold-timer');
        setInterval(() => {
            if (seconds <= 0) return;
            seconds--;
            const m = String(Math.floor(seconds / 60)).padStart(2, '0');
            const s = String(seconds % 60).padStart(2, '0');
            timerEl.textContent = `${m}:${s}`;
        }, 1000);
    </script>
@endsection