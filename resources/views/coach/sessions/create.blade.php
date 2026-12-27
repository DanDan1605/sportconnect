@extends('layouts.coach')

@section('title', 'Host New Session')
@section('header', 'Host a New Match or Coaching Session')

@section('content')
    <div class="max-w-2xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm">
        @if (! $coach->is_verified)
            <div class="p-5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 text-sm space-y-2">
                <p class="font-bold">Admin Verification Required</p>
                <p class="text-xs">
                    Your account is still pending verification. Update your credentials on the Profile page and wait for an Admin to verify your account before publishing sessions.
                </p>
                <a href="{{ route('coach.profile.edit') }}" class="inline-block mt-2 px-4 py-2 bg-amber-600 text-white rounded-lg text-xs font-bold">
                    Go to Profile & Credentials
                </a>
            </div>
        @else
            <form method="POST" action="{{ route('coach.sessions.store') }}" class="space-y-5">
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
                            @foreach (['Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                                <option value="{{ $tier }}">{{ $tier }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Slot Fee (RM)</label>
                        <input type="number" step="0.01" name="price_per_slot" value="{{ old('price_per_slot', '30.00') }}" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Max Slots</label>
                        <input type="number" name="max_players" value="{{ old('max_players', 8) }}" min="2" max="30" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Date & Time</label>
                        <input type="datetime-local" name="session_date" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-extrabold text-sm rounded-xl">
                        Publish Session
                    </button>
                    <a href="{{ route('coach.sessions.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-semibold rounded-xl">
                        Cancel
                    </a>
                </div>
            </form>
        @endif
    </div>
@endsection