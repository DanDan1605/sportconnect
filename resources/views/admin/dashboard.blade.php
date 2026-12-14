@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header', 'Dashboard Overview')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">KL & Selangor Courts</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-2">{{ $totalCourts }}</p>
            <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">{{ $availableCourts }} available now</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Confirmed Bookings</p>
            <p class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ $confirmedBookingsCount }}</p>
            <p class="text-xs text-slate-500 mt-1">Total Revenue: RM {{ number_format($totalRevenue, 2) }}</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Registered Players</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-2">{{ $totalPlayers }}</p>
            <p class="text-xs text-slate-500 mt-1">Active player accounts</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Personal Coaches</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-2">{{ $totalCoaches }}</p>
            <p class="text-xs text-slate-500 mt-1">Active coach accounts</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h2 class="font-bold text-slate-800 dark:text-white">Sessions & Joined Participants</h2>
            <a href="{{ route('admin.sessions.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                + New Session
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Session Title</th>
                        <th class="px-6 py-3">Venue & Address</th>
                        <th class="px-6 py-3">Joined Roster</th>
                        <th class="px-6 py-3">Slots</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($recentSessions as $session)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-800 dark:text-white">{{ $session->title }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-700 dark:text-slate-200">{{ $session->court->name }}</div>
                                <div class="text-xs text-slate-400">{{ $session->address }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($session->confirmedBookings as $booking)
                                        <span class="px-2 py-0.5 text-xs rounded {{ $booking->joined_as === 'coach' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                            {{ $booking->participant_name }} ({{ ucfirst($booking->joined_as) }})
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400">None yet</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-700 dark:text-emerald-400">
                                {{ $session->confirmedBookings->count() }} / {{ $session->max_players }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase {{ $session->status === 'open' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $session->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">No sessions created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection