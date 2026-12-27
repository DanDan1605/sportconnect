@extends('layouts.coach')

@section('title', 'My Sessions')
@section('header', 'My Hosted Sessions')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2 bg-slate-200/70 dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-800">
            @foreach (['upcoming' => 'Upcoming (' . $counts['upcoming'] . ')', 'full' => 'Full (' . $counts['full'] . ')', 'completed' => 'Completed (' . $counts['completed'] . ')'] as $key => $label)
                <a href="{{ route('coach.sessions.index', ['tab' => $key]) }}"
                   class="px-4 py-1.5 rounded-lg text-xs font-bold transition {{ $tab === $key ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <a href="{{ route('coach.sessions.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-900 text-xs font-extrabold rounded-xl">
            + Host New Session
        </a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Session & Venue</th>
                        <th class="px-6 py-3">Mode & Tier</th>
                        <th class="px-6 py-3">Schedule</th>
                        <th class="px-6 py-3">Slots</th>
                        <th class="px-6 py-3">Collected</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($sessions as $session)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900 dark:text-white">{{ $session->title }}</p>
                                <p class="text-xs text-slate-400">{{ $session->court->name }} ({{ $session->court->sport_type }})</p>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $session->mode }} &bull; {{ $session->skill_tier }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-300">
                                {{ $session->session_date->format('D, d M Y • h:i A') }}
                            </td>
                            <td class="px-6 py-4 text-xs font-bold">
                                {{ $session->confirmedBookings->count() }} / {{ $session->max_players }}
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-600 dark:text-emerald-400">
                                RM {{ number_format($session->confirmedBookings->sum('amount_paid'), 2) }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('coach.sessions.show', $session) }}" class="px-3.5 py-1.5 rounded-lg bg-slate-900 dark:bg-amber-500 text-white dark:text-slate-900 text-xs font-bold hover:opacity-90">
                                    Manage Roster
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400 text-sm">
                                No {{ $tab }} sessions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection