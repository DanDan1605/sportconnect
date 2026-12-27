@extends('layouts.admin')

@section('title', 'Users & Coaches Management')
@section('header', 'Users & Coaches Directory')

@section('content')
    <!-- Sport & Skill Level Monitoring Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @foreach (['Futsal', 'Badminton', 'Volleyball'] as $sportName)
            @php
                $playerCount = \App\Models\Player::where('preferred_sport', $sportName)->count();
                $coachCount = \App\Models\Coach::where('sport_specialty', $sportName)->count();
            @endphp
            <div class="bg-white dark:bg-slate-900 p-5 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $sportName }} Interest</p>
                    <p class="text-2xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $playerCount + $coachCount }} Users</p>
                </div>
                <div class="text-right text-xs space-y-1">
                    <span class="block px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 font-semibold">
                        {{ $playerCount }} Players
                    </span>
                    <span class="block px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 font-semibold">
                        {{ $coachCount }} Coaches
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Filter & Add User Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                   class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">

            <select name="sport" class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">
                <option value="">All Sports</option>
                @foreach (['Futsal', 'Badminton', 'Volleyball'] as $sport)
                    <option value="{{ $sport }}" {{ request('sport') === $sport ? 'selected' : '' }}>{{ $sport }}</option>
                @endforeach
            </select>

            <select name="skill_tier" class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">
                <option value="">All Skill Levels</option>
                @foreach (['Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                    <option value="{{ $tier }}" {{ request('skill_tier') === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700">
                Filter
            </button>
            @if (request()->hasAny(['search', 'sport', 'skill_tier']))
                <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500 hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm">
            + Add Player / Coach
        </a>
    </div>

    <!-- Registered Players Table -->
    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h2 class="font-bold text-slate-800 dark:text-white">Registered Players ({{ $players->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Player Name & Email</th>
                        <th class="px-6 py-3">Phone</th>
                        <th class="px-6 py-3">Preferred Sport</th>
                        <th class="px-6 py-3">Skill Level</th>
                        <th class="px-6 py-3">Bookings</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($players as $player)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $player->name }}</div>
                                <div class="text-xs text-slate-400">{{ $player->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $player->phone ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    {{ $player->preferred_sport ?? 'Not Set' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $player->skill_tier }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $player->bookings_count }}</td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', ['type' => 'player', 'id' => $player->id]) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.users.destroy', ['type' => 'player', 'id' => $player->id]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this player account?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 dark:text-rose-400 hover:underline font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">No players found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Personal Coaches Table -->
    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h2 class="font-bold text-slate-800 dark:text-white">Personal Coaches ({{ $coaches->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Coach Name & Email</th>
                        <th class="px-6 py-3">Preferred Sport</th>
                        <th class="px-6 py-3">Skill Level</th>
                        <th class="px-6 py-3">Rate / Hr</th>
                        <th class="px-6 py-3">Verification</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($coaches as $coach)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $coach->name }}</div>
                                <div class="text-xs text-slate-400">{{ $coach->email }} &bull; {{ $coach->phone ?? 'No phone' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300">
                                    {{ $coach->sport_specialty }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $coach->skill_tier ?? 'Advanced' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">RM {{ number_format($coach->coaching_rate, 2) }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.users.toggleVerify', $coach) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    @if ($coach->certification_note)
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 max-w-xs">{{ $coach->certification_note }}</p>
                                    @endif
                                    @if ($coach->certificate_url)
                                    <a href="{{ $coach->certificate_url }}" target="_blank" class="inline-block text-[11px] font-bold text-sky-600 dark:text-sky-400 hover:underline mt-0.5">
                                    View Certificate &nearr;
                                    </a>
                                    @endif
                                    <button type="submit" class="px-2.5 py-1 text-xs font-bold rounded-full transition {{ $coach->is_verified ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                        {{ $coach->is_verified ? 'Verified ✓' : 'Pending (Click to Verify)' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', ['type' => 'coach', 'id' => $coach->id]) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.users.destroy', ['type' => 'coach', 'id' => $coach->id]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this coach account?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 dark:text-rose-400 hover:underline font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">No coaches found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection