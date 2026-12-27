@extends('layouts.coach')

@section('title', 'Tournaments')
@section('header', 'Organize Tournaments')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Submit tournament proposals for Admin approval. Approved tournaments appear publicly for Solo or Team registration.
        </p>
        <a href="{{ route('coach.tournaments.create') }}" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 text-xs font-extrabold rounded-xl">
            + Propose Tournament
        </a>
    </div>

    <div class="space-y-4">
        @forelse ($tournaments as $tournament)
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase
                                {{ match($tournament->status) {
                                    'approved', 'full' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                                    'rejected' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                                    'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                                    default => 'bg-slate-200 text-slate-700',
                                } }}">
                                {{ $tournament->status === 'pending' ? 'Pending Admin Approval' : $tournament->status }}
                            </span>
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                                {{ $tournament->format }} &bull; {{ $tournament->entry_type_label }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $tournament->title }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            {{ $tournament->court->name }} ({{ $tournament->court->sport_type }}) &bull; {{ $tournament->tournament_date->format('D, d M Y • h:i A') }}
                        </p>

                        @if ($tournament->status === 'rejected' && $tournament->admin_feedback)
                            <div class="mt-3 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-800 dark:text-rose-300">
                                <strong>Admin Feedback:</strong> {{ $tournament->admin_feedback }}
                            </div>
                        @endif
                    </div>

                    <div class="text-left sm:text-right space-y-2 shrink-0">
                        <p class="text-sm font-extrabold text-emerald-600 dark:text-emerald-400">
                            RM {{ number_format($tournament->entry_fee, 2) }} <span class="text-xs font-normal text-slate-400">/ entry</span>
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $tournament->confirmedEntries->count() }} / {{ $tournament->max_entries }} entries
                        </p>
                        <div class="flex items-center sm:justify-end gap-2 pt-1">
                            <a href="{{ route('coach.tournaments.show', $tournament) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold">
                                View
                            </a>
                            @if (in_array($tournament->status, ['pending', 'rejected']))
                                <a href="{{ route('coach.tournaments.edit', $tournament) }}" class="px-3 py-1.5 rounded-lg bg-amber-500 text-slate-900 text-xs font-bold">
                                    {{ $tournament->status === 'rejected' ? 'Fix & Resubmit' : 'Edit' }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-10 text-center text-slate-400">
                No tournament proposals yet. Click <strong>+ Propose Tournament</strong> to organize your first event.
            </div>
        @endforelse
    </div>
@endsection