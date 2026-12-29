@extends('layouts.coach')

@section('title', $session->title)
@section('header', 'Manage Session & Attendance')

@section('content')
    @php
        $filled = $session->confirmedBookings->count();
        $attendedCount = $session->confirmedBookings->where('attended', true)->count();
        $percent = min(100, round(($filled / max(1, $session->max_players)) * 100));
    @endphp

    <div class="mb-4">
        <a href="{{ route('coach.sessions.index') }}" class="text-xs font-semibold text-slate-500 hover:underline">&larr; Back to My Sessions</a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 mb-6 flex flex-wrap items-start justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                    {{ $session->mode }} &bull; {{ $session->skill_tier }}
                </span>
                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $session->status === 'open' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-slate-200 text-slate-700' }}">
                    {{ $session->status }}
                </span>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $session->title }}</h2>
            <p class="text-sm text-emerald-700 dark:text-emerald-400 font-semibold mt-1">
                {{ $session->court->name }} ({{ $session->court->sport_type }}) &bull; {{ $session->session_date->format('D, d M Y • h:i A') }}
            <button type="button"
                    onclick="openNearbyMedical({{ $court->id }}, @js($court->name))"
                    class="text-rose-600 dark:text-rose-400 hover:underline font-semibold">
                    + Nearby Medical
            </button>
            </p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $session->address }}</p>
            <div class="mt-2 flex items-center gap-3 text-xs">
                <a href="{{ $session->court->google_maps_url }}" target="_blank" class="text-sky-600 dark:text-sky-400 hover:underline font-semibold">Google Maps &nearr;</a>
                <a href="{{ $session->court->waze_url }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">Waze &nearr;</a>
            </div>
        </div>

        <div class="text-left sm:text-right space-y-2">
            <p class="text-xs text-slate-400 uppercase font-semibold">Collected Revenue</p>
            <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">
                RM {{ number_format($session->confirmedBookings->sum('amount_paid'), 2) }}
            </p>
            <p class="text-xs text-slate-500">{{ $filled }} / {{ $session->max_players }} Slots &bull; {{ $attendedCount }} Checked In</p>
            @if ($filled === 0)
                <form method="POST" action="{{ route('coach.sessions.destroy', $session) }}" onsubmit="return confirm('Delete this session?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 dark:border-rose-800 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950">
                        Delete Session
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="mb-6 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-4">
        <div class="flex justify-between text-xs font-semibold mb-1.5">
            <span>Slot Capacity</span>
            <span>{{ $percent }}% filled</span>
        </div>
        <div class="w-full bg-slate-200 dark:bg-slate-800 rounded-full h-2.5">
            <div class="bg-amber-500 h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
        </div>
    </div>

    <!-- Roster & Check-In Table -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800">
            <h3 class="font-bold text-slate-900 dark:text-white">Confirmed Roster & On-Court Check-In</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Booking Ref</th>
                        <th class="px-6 py-3">Participant</th>
                        <th class="px-6 py-3">Joined As</th>
                        <th class="px-6 py-3">Payment</th>
                        <th class="px-6 py-3 text-right">Attendance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($session->confirmedBookings as $booking)
                        <tr>
                            <td class="px-6 py-4 font-mono text-xs font-bold">{{ $booking->booking_ref }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">{{ $booking->participant_name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $booking->joined_as === 'coach' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $booking->joined_as }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="font-bold text-emerald-600 dark:text-emerald-400">RM {{ number_format($booking->amount_paid, 2) }}</span>
                                <span class="text-slate-400 block">{{ $booking->payment_method }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('coach.bookings.attendance', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg text-xs font-bold border transition {{ $booking->attended ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-300 dark:border-slate-700 hover:border-emerald-500' }}">
                                        {{ $booking->attended ? 'Present ✓' : 'Mark Present' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">No players have locked spots yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection