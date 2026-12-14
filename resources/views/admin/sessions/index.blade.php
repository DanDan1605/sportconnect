@extends('layouts.admin')

@section('title', 'Match & Coaching Sessions')
@section('header', 'Matchmaking & Personal Coaching Sessions')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.sessions.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm">
            + Create New Session
        </a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Session Title</th>
                        <th class="px-6 py-3">Court & Full Address</th>
                        <th class="px-6 py-3">Mode & Tier</th>
                        <th class="px-6 py-3">Joined Participants ({{ \App\Models\SessionBooking::where('status', 'confirmed')->count() }})</th>
                        <th class="px-6 py-3">Slot Price</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($sessions as $session)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-800 dark:text-white">
                                {{ $session->title }}
                                <div class="text-xs font-normal text-slate-400 mt-0.5">{{ $session->session_date->format('d M Y, h:i A') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800 dark:text-slate-200">{{ $session->court->name }} ({{ $session->court->state }})</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $session->address }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $session->mode === 'Funplay' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' }}">
                                    {{ $session->mode }}
                                </span>
                                <div class="text-xs text-slate-500 mt-1">Tier: {{ $session->skill_tier }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-bold text-emerald-700 dark:text-emerald-400 mb-1">
                                    {{ $session->confirmedBookings->count() }} / {{ $session->max_players }} Filled
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($session->confirmedBookings as $booking)
                                        <span class="px-2 py-0.5 text-xs rounded {{ $booking->joined_as === 'coach' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                            {{ $booking->participant_name }} ({{ ucfirst($booking->joined_as) }})
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">No bookings yet</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-700 dark:text-emerald-400">RM {{ number_format($session->price_per_slot, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase {{ $session->status === 'open' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $session->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.sessions.edit', $session) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.sessions.destroy', $session) }}" method="POST" class="inline" onsubmit="return confirm('Delete this session?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 dark:text-rose-400 hover:underline font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">No sessions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection