@extends('layouts.coach')

@section('title', 'Profile & Credentials')
@section('header', 'Coach Profile & Verification Credentials')

@section('content')
    <div class="max-w-2xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Account & Coaching Details</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Optionally attach a coaching certificate or bio for Admin review.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $coach->is_verified ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' }}">
                {{ $coach->is_verified ? 'Verified Coach ✓' : 'Pending Verification' }}
            </span>
        </div>

        <form method="POST" action="{{ route('coach.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $coach->name) }}" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $coach->phone) }}"
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $coach->email) }}" required
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Sport Specialty</label>
                    <select name="sport_specialty" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach (['Futsal', 'Badminton', 'Volleyball'] as $sport)
                            <option value="{{ $sport }}" {{ $coach->sport_specialty === $sport ? 'selected' : '' }}>{{ $sport }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Skill Tier</label>
                    <select name="skill_tier" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach (['Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                            <option value="{{ $tier }}" {{ $coach->skill_tier === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Rate (RM / hr)</label>
                    <input type="number" step="0.01" name="coaching_rate" value="{{ old('coaching_rate', $coach->coaching_rate) }}" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <!-- Verification Credentials Section -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Verification Details (Optional)</h3>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Experience / Certification Note</label>
                    <textarea name="certification_note" rows="3" placeholder="e.g., BAM Level 1 Coaching Certificate (2024), 5 years coaching Selangor youth squad..."
                              class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">{{ old('certification_note', $coach->certification_note) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Upload Certificate (PDF, JPG, PNG — Max 4MB)</label>
                    <input type="file" name="certificate" accept=".pdf,.jpg,.jpeg,.png"
                           class="block w-full text-xs text-slate-600 dark:text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-slate-900 hover:file:bg-amber-600">
                    @error('certificate') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror

                    @if ($coach->certificate_url)
                        <p class="text-xs mt-2 text-emerald-600 dark:text-emerald-400">
                            Current file uploaded:
                            <a href="{{ $coach->certificate_url }}" target="_blank" class="underline font-bold">Preview Certificate &nearr;</a>
                        </p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200 dark:border-slate-800">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">New Password (Optional)</label>
                    <input type="password" name="password" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 text-sm font-extrabold rounded-xl">
                Save Profile & Credentials
            </button>
        </form>
    </div>
@endsection