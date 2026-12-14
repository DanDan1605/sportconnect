@extends('layouts.admin')

@section('title', 'Bookings & Payments')
@section('header', 'Bookings, Court Rentals & Attendance Audit')

@section('content')
    <!-- Match & Coaching Slot Bookings -->
    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800">
            <h2 class="font-bold text-slate-800 dark:text-white">Match & Coaching Slot Bookings ({{ $bookings->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Booking Ref</th>
                        <th class="px-6 py-3">Participant</th>
                        <th class="px-6 py-3">Joined As</th>
                        <th class="px-6 py-3">Session & Venue</th>
                        <th class="px-6 py-3">Amount & Method</th>
                        <th class="px-6 py-3">Attendance</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 font-mono font-bold text-slate-800 dark:text-slate-200">{{ $booking->booking_ref }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">{{ $booking->participant_name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $booking->joined_as === 'coach' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' }}">
                                    {{ $booking->joined_as }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800 dark:text-slate-200">{{ $booking->sportsSession->title }}</div>
                                <div class="text-xs text-slate-400">{{ $booking->sportsSession->court->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-emerald-700 dark:text-emerald-400">RM {{ number_format($booking->amount_paid, 2) }}</div>
                                <div class="text-xs text-slate-400">{{ $booking->payment_method }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.bookings.attendance', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-bold rounded-full {{ $booking->attended ? 'bg-teal-100 text-teal-800 dark:bg-teal-900/40 dark:text-teal-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                                        {{ $booking->attended ? 'Present ✓' : 'Not Checked In' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase {{ $booking->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">No session bookings recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Standalone Court Rentals -->
    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800">
            <h2 class="font-bold text-slate-800 dark:text-white">Full Court Rentals ({{ $courtBookings->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Rental Ref</th>
                        <th class="px-6 py-3">Booked By</th>
                        <th class="px-6 py-3">Court & Sport</th>
                        <th class="px-6 py-3">Date & Slot</th>
                        <th class="px-6 py-3">Total Paid</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($courtBookings as $rental)
                        <tr>
                            <td class="px-6 py-4 font-mono font-bold text-slate-800 dark:text-slate-200">{{ $rental->booking_ref }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">{{ $rental->renter_name }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800 dark:text-slate-200">{{ $rental->court->name }}</div>
                                <div class="text-xs text-slate-400">{{ $rental->court->sport_type }} &bull; {{ $rental->court->state }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-300">
                                {{ $rental->booking_date->format('d M Y') }} &bull; {{ $rental->start_time }} ({{ $rental->duration_hours }} hr)
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-700 dark:text-emerald-400">
                                RM {{ number_format($rental->total_price, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase {{ $rental->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $rental->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">No standalone court rentals recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection