@extends('layouts.admin')

@section('title', 'Edit User')
@section('header', 'Edit ' . ucfirst($type) . ': ' . $record->name)

@section('content')
    <div class="max-w-2xl bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
        <form method="POST" action="{{ route('admin.users.update', ['type' => $type, 'id' => $record->id]) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $record->name) }}" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $record->phone) }}"
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $record->email) }}" required
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            @php
                $currentSport = $type === 'coach' ? $record->sport_specialty : $record->preferred_sport;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Preferred Sport</label>
                    <select name="preferred_sport" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach (['Futsal', 'Badminton', 'Volleyball'] as $sport)
                            <option value="{{ $sport }}" {{ $currentSport === $sport ? 'selected' : '' }}>{{ $sport }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Skill Level</label>
                    <select name="skill_tier" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach (['Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                            <option value="{{ $tier }}" {{ $record->skill_tier === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($type === 'coach')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Coaching Rate (RM/hr)</label>
                        <input type="number" step="0.01" name="coaching_rate" value="{{ old('coaching_rate', $record->coaching_rate) }}"
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 mt-5">
                        <input type="checkbox" name="is_verified" value="1" {{ $record->is_verified ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600">
                        Verified Coach Status
                    </label>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Reset Password (Optional)</label>
                <input type="password" name="password" placeholder="Leave blank to keep current password"
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
                    Update Profile
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-lg">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection