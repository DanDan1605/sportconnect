@extends('layouts.client')

@section('title', 'Explore Matches & Courts')

@section('content')
    @php
        $isCoach = Auth::guard('coach')->check();
    @endphp

    <div class="bg-gradient-to-r from-slate-900 to-emerald-900 rounded-2xl p-8 text-white mb-6 shadow-md">
        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold uppercase tracking-wide">
            Kuala Lumpur & Selangor Sports Network
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold mt-3">Find Your Next Match or Personal Coach</h1>
        <p class="text-slate-300 text-sm mt-2 max-w-2xl">
            Filter Funplay or Skill-Leveled games across Futsal, Badminton, and Volleyball, calculate distance to courts, or book an entire partner court.
        </p>

        <form method="GET" action="{{ route('client.explore') }}" class="mt-6 grid grid-cols-1 sm:grid-cols-5 gap-3 bg-white/10 p-3 rounded-xl backdrop-blur">
            <select name="sport_type" class="rounded-lg border-0 text-slate-800 text-sm">
                <option value="">All Sports</option>
                @foreach (['Futsal', 'Badminton', 'Volleyball'] as $sport)
                    <option value="{{ $sport }}" {{ request('sport_type') === $sport ? 'selected' : '' }}>{{ $sport }}</option>
                @endforeach
            </select>

            <select name="state" class="rounded-lg border-0 text-slate-800 text-sm">
                <option value="">All States (KL & Selangor)</option>
                <option value="Kuala Lumpur" {{ request('state') === 'Kuala Lumpur' ? 'selected' : '' }}>Kuala Lumpur</option>
                <option value="Selangor" {{ request('state') === 'Selangor' ? 'selected' : '' }}>Selangor</option>
            </select>

            <select name="mode" class="rounded-lg border-0 text-slate-800 text-sm">
                <option value="">All Modes</option>
                <option value="Funplay" {{ request('mode') === 'Funplay' ? 'selected' : '' }}>Funplay</option>
                <option value="Skill-Leveled" {{ request('mode') === 'Skill-Leveled' ? 'selected' : '' }}>Skill-Leveled</option>
            </select>

            <select name="skill_tier" class="rounded-lg border-0 text-slate-800 text-sm">
                <option value="">All Skill Tiers</option>
                @foreach (['Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                    <option value="{{ $tier }}" {{ request('skill_tier') === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm rounded-lg py-2 transition">
                    Search
                </button>
                @if(request()->hasAny(['sport_type', 'state', 'mode', 'skill_tier']))
                    <a href="{{ route('client.explore') }}" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-white text-xs font-semibold rounded-lg flex items-center">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Indirect Geolocation Proximity Bar -->
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-4 mb-8 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 text-xs font-bold">
                Venue Proximity
            </span>
            <p id="geo-status" class="text-xs text-slate-600 dark:text-slate-300">
                Select a KL/Selangor landmark or use browser GPS to calculate distance (km) to every court.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <select id="preset-location" onchange="applyPresetLocation(this.value)"
                    class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-xs">
                <option value="">-- Quick Area Pin (KL / Selangor) --</option>
                <option value="3.1340,101.6869,KL Sentral (Kuala Lumpur)">KL Sentral, KL</option>
                <option value="3.1292,101.6712,Bangsar (Kuala Lumpur)">Bangsar, KL</option>
                <option value="3.1073,101.6067,Petaling Jaya (Selangor)">Petaling Jaya, Selangor</option>
                <option value="3.0733,101.5185,Shah Alam (Selangor)">Shah Alam, Selangor</option>
            </select>

            <button type="button" onclick="useBrowserGps()"
                    class="px-3 py-1.5 bg-slate-800 dark:bg-emerald-600 hover:bg-slate-700 text-white text-xs font-semibold rounded-lg transition">
                Use My GPS
            </button>
        </div>
    </div>

    <!-- Matchmaking & Coaching Sessions -->
    <div class="mb-10">
        <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Matchmaking & Coaching Sessions ({{ $sessions->count() }})</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="sessions-grid">
            @forelse ($sessions as $session)
                @php
                    $filled = $session->confirmedBookings->count();
                    $percent = min(100, round(($filled / max(1, $session->max_players)) * 100));
                    $alreadyJoined = in_array($session->id, $joinedSessionIds);
                    $isFull = $session->status === 'full' || $filled >= $session->max_players;
                    $tierEligible = $session->mode === 'Funplay' || $isCoach || ($currentUser->skill_tier === $session->skill_tier);
                    $coords = $session->court->resolved_coordinates;
                @endphp

                <div class="geo-card bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col justify-between"
                     data-lat="{{ $coords['lat'] }}" data-lng="{{ $coords['lng'] }}">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-1.5">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full {{ $session->mode === 'Funplay' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' }}">
                                    {{ $session->mode }} &bull; {{ $session->skill_tier }}
                                </span>
                                @if (! $tierEligible)
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">
                                        Tier Locked (You: {{ $currentUser->skill_tier }})
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="distance-badge hidden px-2 py-0.5 text-[11px] font-mono font-bold rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300"></span>
                                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $session->court->sport_type }}</span>
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $session->title }}</h3>
                        <p class="text-sm font-medium text-emerald-700 dark:text-emerald-400 mt-1">{{ $session->court->name }} ({{ $session->court->state }})</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $session->address }}</p>

                        <!-- Google Maps, Waze & Nearby Medical Links -->
                        <div class="mt-2 flex flex-wrap items-center gap-3 text-xs">
                        <a href="{{ $session->court->google_maps_url }}" target="_blank" class="text-sky-600 dark:text-sky-400 hover:underline font-medium">
                        Open Google Maps &nearr;
                        </a>
                        <a href="{{ $session->court->waze_url }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                        Open Waze &nearr;
                        </a>
                        <button type="button"
                                onclick="openNearbyMedical({{ $session->court->id }}, @js($session->court->name))"
                                class="text-rose-600 dark:text-rose-400 hover:underline font-semibold">
                                + Nearby Medical
                        </button>
                </div>

                        <!-- Live Slot Counter Bar -->
                        <div class="mt-4">
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-slate-600 dark:text-slate-300">Slots Locked</span>
                                <span class="{{ $isFull ? 'text-rose-600' : 'text-emerald-600 dark:text-emerald-400' }}">
                                    {{ $filled }} / {{ $session->max_players }} Players
                                </span>
                            </div>
                            <div class="w-full bg-slate-200 dark:bg-slate-800 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <!-- Who's Joining Roster -->
                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block mb-2">
                                Confirmed Roster ({{ $filled }}):
                            </span>
                            <div class="flex flex-wrap gap-1.5">
                                @forelse ($session->confirmedBookings as $booking)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $booking->joined_as === 'coach' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">
                                        {{ $booking->participant_name }}
                                        <span class="text-[10px] uppercase font-bold opacity-75">({{ $booking->joined_as }})</span>
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400 italic">No spots locked yet—be the first!</span>
                                @endforelse
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-2 text-xs text-slate-600 dark:text-slate-300">
                            <div>
                                <span class="text-slate-400 block">Schedule</span>
                                <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $session->session_date->format('D, d M Y • h:i A') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Session Lead Coach</span>
                                <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $session->coach ? $session->coach->name : 'Community Host' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">Slot Fee</span>
                            <span class="text-lg font-extrabold text-slate-900 dark:text-white">RM {{ number_format($session->price_per_slot, 2) }}</span>
                        </div>

                        @if ($alreadyJoined)
                            <a href="{{ route('client.bookings') }}" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-emerald-700 dark:text-emerald-400 text-xs font-bold rounded-lg">
                                Spot Locked &check;
                            </a>
                        @elseif ($isFull)
                            <span class="px-4 py-2 bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 text-xs font-bold rounded-lg">
                                Session Full
                            </span>
                        @elseif (! $tierEligible)
                            <a href="{{ route('client.profile.edit') }}" class="px-4 py-2 bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 text-xs font-bold rounded-lg">
                                Requires {{ $session->skill_tier }} Tier
                            </a>
                        @else
                            <a href="{{ route('client.sessions.book', $session) }}"
                               class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition">
                                Join & Lock Spot
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-8 text-center text-slate-400">
                    No open sessions match your filter criteria.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Partner Courts (With Standalone Rental + Indirect Geolocation) -->
    <div>
        <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Available Partner Courts — Book Full Court ({{ $courts->count() }})</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5" id="courts-grid">
            @foreach ($courts as $court)
                @php
                    $courtCoords = $court->resolved_coordinates;
                @endphp
                <div class="geo-card bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm flex flex-col justify-between"
                     data-lat="{{ $courtCoords['lat'] }}" data-lng="{{ $courtCoords['lng'] }}">
                    <div>
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="font-bold text-emerald-700 dark:text-emerald-400 uppercase">{{ $court->sport_type }}</span>
                            <div class="flex items-center gap-1.5">
                                <span class="distance-badge hidden px-2 py-0.5 text-[11px] font-mono font-bold rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300"></span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-medium">{{ $court->state }}</span>
                            </div>
                        </div>

                        <h3 class="font-bold text-slate-900 dark:text-white">{{ $court->name }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Area: {{ $court->area }}</p>
                        @if ($court->address)
                            <p class="text-xs text-slate-400 mt-0.5">{{ $court->address }}</p>
                        @endif

                        <div class="mt-2 flex items-center gap-3 text-xs">
                            <a href="{{ $court->google_maps_url }}" target="_blank" class="text-sky-600 dark:text-sky-400 hover:underline font-medium">Maps &nearr;</a>
                            <a href="{{ $court->waze_url }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">Waze &nearr;</a>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">
                            RM {{ number_format($court->hourly_rate, 2) }} <span class="text-xs font-normal text-slate-400">/ hr</span>
                        </p>
                        <a href="{{ route('client.courts.book', $court) }}"
                           class="px-3.5 py-1.5 bg-slate-900 dark:bg-emerald-600 hover:bg-slate-700 dark:hover:bg-emerald-500 text-white text-xs font-semibold rounded-lg transition">
                            Rent Court
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function haversineKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
        }

        function updateDistances(userLat, userLng, label) {
            document.getElementById('geo-status').innerHTML =
                `Showing distances from <strong class="text-emerald-600 dark:text-emerald-400">${label}</strong> (sorted nearest first).`;

            ['sessions-grid', 'courts-grid'].forEach(gridId => {
                const grid = document.getElementById(gridId);
                if (!grid) return;
                const cards = Array.from(grid.querySelectorAll('.geo-card'));

                cards.forEach(card => {
                    const cLat = parseFloat(card.dataset.lat);
                    const cLng = parseFloat(card.dataset.lng);
                    const dist = haversineKm(userLat, userLng, cLat, cLng);
                    card.dataset.distance = dist;
                    const badge = card.querySelector('.distance-badge');
                    if (badge) {
                        badge.textContent = `~${dist.toFixed(1)} km`;
                        badge.classList.remove('hidden');
                    }
                });

                cards.sort((a, b) => parseFloat(a.dataset.distance) - parseFloat(b.dataset.distance));
                cards.forEach(card => grid.appendChild(card));
            });
        }

        function applyPresetLocation(val) {
            if (!val) return;
            const [lat, lng, label] = val.split(',');
            updateDistances(parseFloat(lat), parseFloat(lng), label);
        }

        function useBrowserGps() {
            const statusEl = document.getElementById('geo-status');
            if (!navigator.geolocation) {
                statusEl.textContent = 'Geolocation is not supported by your browser. Please select a Quick Area Pin.';
                return;
            }
            statusEl.textContent = 'Requesting device coordinates...';
            navigator.geolocation.getCurrentPosition(
                pos => updateDistances(pos.coords.latitude, pos.coords.longitude, 'Your Live Device GPS'),
                () => {
                    statusEl.textContent = 'Browser GPS blocked on HTTP—select a KL/Selangor Quick Area Pin on the right instead.';
                }
            );
        }
    </script>
@endsection