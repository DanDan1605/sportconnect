@extends('layouts.client')

@section('title', 'My Bookings')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">My Locked Spots & Court Reservations</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">View your confirmed matches, standalone court rentals, and fellow participants.</p>
        </div>
        <a href="{{ route('client.explore') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
            + Explore More
        </a>
    </div>

    <!-- Match & Coaching Bookings -->
    <h2 class="text-base font-bold text-slate-800 dark:text-white mb-3">Matchmaking & Coaching Spots ({{ $bookings->count() }})</h2>
    <div class="space-y-4 mb-10">
        @forelse ($bookings as $booking)
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 text-xs font-mono font-bold rounded bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200">
                            {{ $booking->booking_ref }}
                        </span>
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $booking->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-800' }}">
                            {{ $booking->status }}
                        </span>
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full {{ $booking->joined_as === 'coach' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' }}">
                            Joined as {{ ucfirst($booking->joined_as) }}
                        </span>
                        @if ($booking->attended)
                            <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-teal-100 text-teal-800 dark:bg-teal-900/40 dark:text-teal-300">
                                Checked In &check;
                            </span>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $booking->sportsSession->title }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        {{ $booking->sportsSession->court->name }} &bull; {{ $booking->sportsSession->session_date->format('D, d M Y • h:i A') }}
                    </p>

                    <div class="pt-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 mr-2">Players in Match:</span>
                        @foreach ($booking->sportsSession->confirmedBookings as $peer)
                            <span class="inline-block px-2 py-0.5 text-xs rounded bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 mr-1 mb-1">
                                {{ $peer->participant_name }} ({{ ucfirst($peer->joined_as) }})
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="text-left md:text-right shrink-0 space-y-2">
                    <p class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400">RM {{ number_format($booking->amount_paid, 2) }}</p>
                    <p class="text-xs text-slate-400">Paid via {{ $booking->payment_method }}</p>

                    @if ($booking->status === 'confirmed')
                        <form method="POST" action="{{ route('client.bookings.cancel', $booking) }}" onsubmit="return confirm('Cancel this booking and release your spot?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 dark:border-rose-800 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950">
                                Cancel Slot
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-8 text-center text-slate-400">
                No match spots locked yet.
            </div>
        @endforelse
    </div>

    <!-- Standalone Court Rentals -->
    <h2 class="text-base font-bold text-slate-800 dark:text-white mb-3">Full Court Rentals ({{ $courtBookings->count() }})</h2>
    <div class="space-y-4">
        @forelse ($courtBookings as $rental)
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 text-xs font-mono font-bold rounded bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200">
                            {{ $rental->booking_ref }}
                        </span>
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $rental->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-800' }}">
                            {{ $rental->status }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $rental->court->name }} ({{ $rental->court->sport_type }})</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        {{ $rental->booking_date->format('D, d M Y') }} &bull; {{ $rental->start_time }} ({{ $rental->duration_hours }} hr)
                    </p>
                </div>

                <div class="text-left md:text-right shrink-0 space-y-2">
                    <p class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400">RM {{ number_format($rental->total_price, 2) }}</p>
                    <p class="text-xs text-slate-400">Paid via {{ $rental->payment_method }}</p>
                    @if ($rental->status === 'confirmed')
                        <form method="POST" action="{{ route('client.court-bookings.cancel', $rental) }}" onsubmit="return confirm('Cancel this court reservation?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 dark:border-rose-800 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950">
                                Cancel Court
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-8 text-center text-slate-400">
                No standalone court rentals yet.
            </div>
        @endforelse
    </div>

    <!-- Tournament Entries -->
    <h2 class="text-base font-bold text-slate-800 dark:text-white mt-10 mb-3">Tournament Entries ({{ $tournamentEntries->count() }})</h2>
    <div class="space-y-4">
        @forelse ($tournamentEntries as $entry)
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 text-xs font-mono font-bold rounded bg-slate-100 dark:bg-slate-800">{{ $entry->booking_ref }}</span>
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $entry->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-800' }}">
                            {{ $entry->status }}
                        </span>
                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $entry->entry_mode === 'team' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $entry->entry_mode }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $entry->tournament->title }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        {{ $entry->tournament->court->name }} &bull; {{ $entry->tournament->tournament_date->format('D, d M Y • h:i A') }}
                        @if ($entry->entry_mode === 'team' && $entry->team_name)
                            &bull; Team: <strong>{{ $entry->team_name }}</strong>
                        @endif
                    </p>
                </div>

                <div class="text-left md:text-right shrink-0 space-y-2">
                    <p class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400">RM {{ number_format($entry->amount_paid, 2) }}</p>
                    @if ($entry->status === 'confirmed')
                        <form method="POST" action="{{ route('client.tournaments.cancel', $entry) }}" onsubmit="return confirm('Cancel this tournament entry?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 dark:border-rose-800 text-xs font-semibold text-rose-600">
                                Cancel Entry
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-8 text-center text-slate-400">
                No tournament registrations yet.
            </div>
        @endforelse
    </div>
@endsection