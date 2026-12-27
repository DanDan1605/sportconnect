@extends('layouts.admin')

@section('title', 'Tournament Approvals')
@section('header', 'Tournaments & Verification Queue')

@section('content')
    <div class="flex flex-wrap items-center gap-2 mb-6">
        @foreach (['all' => 'All (' . $counts['all'] . ')', 'pending' => 'Pending (' . $counts['pending'] . ')', 'approved' => 'Approved / Full (' . $counts['approved'] . ')', 'rejected' => 'Rejected (' . $counts['rejected'] . ')'] as $key => $label)
            <a href="{{ route('admin.tournaments.index', ['status' => $key]) }}"
               class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $status === $key ? 'bg-slate-900 text-white dark:bg-emerald-600' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse ($tournaments as $tournament)
            @php $conflicts = $tournament->venue_conflicts; @endphp

            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1.5 flex-1">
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

                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $tournament->title }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Proposed by <strong class="text-slate-800 dark:text-slate-200">{{ $tournament->coach->name }}</strong>
                            ({{ $tournament->coach->is_verified ? 'Verified ✓' : 'Unverified' }})
                            &bull; {{ $tournament->court->name }} ({{ $tournament->court->state }})
                            &bull; {{ $tournament->tournament_date->format('D, d M Y • h:i A') }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Fee: <strong>RM {{ number_format($tournament->entry_fee, 2) }}</strong>
                            &bull; Prize Pool: <strong>RM {{ number_format($tournament->prize_pool, 2) }}</strong>
                            &bull; Entries: <strong>{{ $tournament->confirmedEntries->count() }} / {{ $tournament->max_entries }}</strong>
                            @if ($tournament->team_size)
                                &bull; Team Size: <strong>{{ $tournament->team_size }}</strong>
                            @endif
                        </p>

                        @if ($tournament->rules)
                            <p class="text-xs text-slate-600 dark:text-slate-300 pt-1 whitespace-pre-line">{{ $tournament->rules }}</p>
                        @endif

                        @if (count($conflicts) > 0 && $tournament->status === 'pending')
                            <div class="mt-2 p-3 rounded-lg bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-xs text-amber-800 dark:text-amber-300">
                                <strong>Venue Date Conflict Detected:</strong> {{ implode(' | ', $conflicts) }}
                            </div>
                        @endif

                        @if ($tournament->status === 'rejected' && $tournament->admin_feedback)
                            <div class="mt-2 p-3 rounded-lg bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-800 dark:text-rose-300">
                                <strong>Sent Feedback:</strong> {{ $tournament->admin_feedback }}
                            </div>
                        @endif
                    </div>

                    @if (in_array($tournament->status, ['pending', 'rejected']))
                        <div class="shrink-0 w-full sm:w-72 space-y-2">
                            <form method="POST" action="{{ route('admin.tournaments.approve', $tournament) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg">
                                    Approve & Publish Live
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.tournaments.reject', $tournament) }}" class="space-y-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                                @csrf
                                @method('PATCH')
                                <textarea name="admin_feedback" rows="2" required placeholder="Reason if rejecting (e.g., Venue clash on this date)..."
                                          class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-xs"></textarea>
                                <button type="submit" class="w-full py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg">
                                    Reject with Feedback
                                </button>
                            </form>
                        </div>
                    @elseif ($tournament->verifier)
                        <p class="text-[11px] text-slate-400 shrink-0">
                            Approved by {{ $tournament->verifier->name }}<br>
                            {{ $tournament->verified_at?->format('d M Y, h:i A') }}
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-10 text-center text-slate-400">
                No tournaments match this filter.
            </div>
        @endforelse
    </div>
@endsection