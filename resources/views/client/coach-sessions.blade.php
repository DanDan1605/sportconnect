@extends('layouts.client')

@section('title', 'Coach Session Studio')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Coach Session Studio</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Publish coaching clinics or tiered sparring matches across KL & Selangor and check in arriving players.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300">
                Specialty: {{ $coach->sport_specialty }} ({{ $coach->skill_tier }})
            </span>
            @if ($coach->is_verified)
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                    Verified Coach &check;
                </span>
            @else
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                    Pending Admin Verification
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Publish New Session Form (Locked if Unverified) -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm h-fit">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">+ Host a New Session</h2>

            @if (! $coach->is_verified)
                <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 text-xs space-y-2">
                    <p class="font-bold text-sm">Verification Required to Host</p>
                    <p>
                        Your coach profile is currently <strong>Pending Admin Verification</strong>. You can still join matches on Explore Matches, and once an Admin approves your account in <em>Users & Coaches</em>, hosting will unlock automatically.
                    </p>
                </div>
            @else
                <form method="POST" action="{{ route('client.coach.sessions.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Session Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., Bangsar Smash & Footwork Clinic" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Partner Court</label>
                        <select name="court_id" required class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                            @foreach ($courts as $court)
                                <option value="{{ $court->id }}">{{ $court->name }} ({{ $court->sport_type }} - {{ $court->state }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Full Venue Address</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Street address, postcode, city" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Mode</label>
                            <select name="mode" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                                <option value="Skill-Leveled">Skill-Leveled</option>
                                <option value="Funplay">Funplay</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Target Skill Tier</label>
                            <select name="skill_tier" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                                <option value="National">National</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Slot Fee (RM)</label>
                            <input type="number" step="0.01" name="price_per_slot" value="{{ old('price_per_slot', '30.00') }}" required
                                   class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Max Slots</label>
                            <input type="number" name="max_players" value="{{ old('max_players', 6) }}" min="2" max="30" required
                                   class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Date & Time</label>
                        <input type="datetime-local" name="session_date" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl transition">
                        Publish Coaching Session
                    </button>
                </form>
            @endif
        </div>

        <!-- Hosted Sessions & Attendance Check-In -->
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">My Hosted Sessions ({{ $hostedSessions->count() }})</h2>

            @forelse ($hostedSessions as $session)
                @php
                    $filled = $session->confirmedBookings->count();
                    $earnings = $session->confirmedBookings->sum('amount_paid');
                @endphp

                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $session->mode }} &bull; {{ $session->skill_tier }}
                                </span>
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $session->status === 'open' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $session->status }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $session->title }}</h3>
                            <p class="text-xs text-emerald-700 dark:text-emerald-400 font-semibold mt-0.5">
                                {{ $session->court->name }} ({{ $session->court->sport_type }}) &bull; {{ $session->session_date->format('D, d M Y • h:i A') }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $session->address }}</p>
                        </div>

                        <div class="text-right">
                            <p class="text-xs text-slate-400">Collected Revenue</p>
                            <p class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400">RM {{ number_format($earnings, 2) }}</p>
                            <p class="text-xs text-slate-500">{{ $filled }} / {{ $session->max_players }} Slots</p>
                        </div>
                    </div>

                    <!-- Enrolled Roster with On-Court Attendance Check-In -->
                    <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-end justify-between gap-4">
                        <div class="flex-1">
                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block mb-2">
                                Enrolled Roster (Click to Toggle On-Court Check-In):
                            </span>
                            <div class="flex flex-wrap gap-2">
                                @forelse ($session->confirmedBookings as $booking)
                                    <form method="POST" action="{{ route('client.coach.bookings.attendance', $booking) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ $booking->attended ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-emerald-500' }}">
                                            {{ $booking->participant_name }} ({{ ucfirst($booking->joined_as) }})
                                            &bull; {{ $booking->attended ? 'Checked In ✓' : 'Mark Present' }}
                                        </button>
                                    </form>
                                @empty
                                    <span class="text-xs text-slate-400 italic">Waiting for players to lock spots...</span>
                                @endforelse
                            </div>
                        </div>

                        <form method="POST" action="{{ route('client.coach.sessions.destroy', $session) }}" onsubmit="return confirm('Delete this hosted session?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 dark:border-rose-800 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950">
                                Remove Session
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-10 text-center text-slate-400">
                    You haven't hosted any sessions yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection