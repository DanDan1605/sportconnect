@extends('layouts.coach')

@section('title', $tournament->title)
@section('header', 'Tournament Details & Entries')

@section('content')
    <div class="mb-4">
        <a href="{{ route('coach.tournaments.index') }}" class="text-xs font-semibold text-slate-500 hover:underline">&larr; Back to Tournaments</a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 mb-6 flex flex-wrap items-start justify-between gap-6">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase
                    {{ match($tournament->status) {
                        'approved', 'full' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                        'rejected' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                        'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                        default => 'bg-slate-200 text-slate-700',
                    } }}">
                    {{ $tournament->status }}
                </span>
                <span class="text-xs font-semibold text-slate-500">
                    {{ $tournament->format }} &bull; {{ $tournament->entry_type_label }} &bull; {{ $tournament->skill_tier }}
                </span>
            </div>

            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $tournament->title }}</h2>
            <p class="text-sm text-emerald-700 dark:text-emerald-400 font-semibold">
                {{ $tournament->court->name }} ({{ $tournament->court->sport_type }}) &bull; {{ $tournament->tournament_date->format('D, d M Y • h:i A') }}
            </p>
            @if ($tournament->rules)
                <p class="text-xs text-slate-600 dark:text-slate-300 max-w-2xl whitespace-pre-line pt-1">{{ $tournament->rules }}</p>
            @endif
        </div>

        <div class="text-left sm:text-right space-y-2">
            <p class="text-xs text-slate-400 uppercase font-semibold">Entry Revenue</p>
            <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">
                RM {{ number_format($tournament->confirmedEntries->sum('amount_paid'), 2) }}
            </p>
            <p class="text-xs text-slate-500">
                Fee: RM {{ number_format($tournament->entry_fee, 2) }} &bull; Prize Pool: RM {{ number_format($tournament->prize_pool, 2) }}
            </p>
            <div class="flex sm:justify-end gap-2 pt-2">
                @if (in_array($tournament->status, ['pending', 'rejected']))
                    <a href="{{ route('coach.tournaments.edit', $tournament) }}" class="px-3.5 py-1.5 rounded-lg bg-amber-500 text-slate-900 text-xs font-bold">
                        Edit & Resubmit
                    </a>
                @endif
                @if ($tournament->confirmedEntries->isEmpty())
                    <form method="POST" action="{{ route('coach.tournaments.destroy', $tournament) }}" onsubmit="return confirm('Delete this tournament?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-rose-300 dark:border-rose-800 text-xs font-semibold text-rose-600">
                            Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if ($tournament->status === 'rejected' && $tournament->admin_feedback)
        <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-sm text-rose-800 dark:text-rose-300">
            <strong>Admin Feedback:</strong> {{ $tournament->admin_feedback }}
        </div>
    @endif

    @if (count($tournament->venue_conflicts) > 0 && $tournament->status === 'pending')
        <div class="mb-6 p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-xs text-amber-800 dark:text-amber-300">
            <strong>Heads-up (Venue Date Conflict):</strong> {{ implode(' | ', $tournament->venue_conflicts) }}
        </div>
    @endif

    <!-- Registered Entries -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800">
            <h3 class="font-bold text-slate-900 dark:text-white">
                Confirmed Entries ({{ $tournament->confirmedEntries->count() }} / {{ $tournament->max_entries }})
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Ref</th>
                        <th class="px-6 py-3">Mode</th>
                        <th class="px-6 py-3">Registrant / Team</th>
                        <th class="px-6 py-3">Members</th>
                        <th class="px-6 py-3">Paid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($tournament->confirmedEntries as $entry)
                        <tr>
                            <td class="px-6 py-4 font-mono text-xs font-bold">{{ $entry->booking_ref }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase {{ $entry->entry_mode === 'team' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' }}">
                                    {{ $entry->entry_mode }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $entry->display_label }}</p>
                                @if ($entry->entry_mode === 'team')
                                    <p class="text-xs text-slate-400">Captain: {{ $entry->registrant_name }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500 dark:text-slate-400">
                                {{ $entry->team_members ?: '—' }}
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-600 dark:text-emerald-400">
                                RM {{ number_format($entry->amount_paid, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">No entries registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection