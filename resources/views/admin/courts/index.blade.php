@extends('layouts.admin')

@section('title', 'Courts Management')
@section('header', 'KL & Selangor Courts Management')

@section('content')
    <!-- Filter & Add Court Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.courts.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search court, area, or sport..."
                   class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">

            <select name="state" class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">
                <option value="">All States (KL & Selangor)</option>
                <option value="Kuala Lumpur" {{ request('state') === 'Kuala Lumpur' ? 'selected' : '' }}>Kuala Lumpur</option>
                <option value="Selangor" {{ request('state') === 'Selangor' ? 'selected' : '' }}>Selangor</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700">
                Filter
            </button>

            @if (request()->hasAny(['search', 'state']))
                <a href="{{ route('admin.courts.index') }}" class="text-sm text-slate-500 hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.courts.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm">
            + Add New Court
        </a>
    </div>

    <!-- Courts Table -->
    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Court Name & Geolocation</th>
                        <th class="px-6 py-3">Sport</th>
                        <th class="px-6 py-3">State & Area</th>
                        <th class="px-6 py-3">Hourly Rate</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($courts as $court)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $court->name }}</div>
                                @if ($court->address)
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $court->address }}</div>
                                @endif
                                <div class="flex items-center gap-3 text-xs mt-1">
                                    <a href="{{ $court->google_maps_url }}" target="_blank" class="text-sky-600 dark:text-sky-400 hover:underline font-medium">
                                        Google Maps &nearr;
                                    </a>
                                    <a href="{{ $court->waze_url }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                                        Waze &nearr;
                                    </a>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    {{ $court->sport_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800 dark:text-slate-200">{{ $court->area }}</div>
                                <div class="text-xs text-slate-400">{{ $court->state }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-100">
                                RM {{ number_format($court->hourly_rate, 2) }} / hr
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase {{ $court->status === 'available' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                    {{ $court->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.courts.edit', $court) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.courts.destroy', $court) }}" method="POST" class="inline" onsubmit="return confirm('Delete this court?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 dark:text-rose-400 hover:underline font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">No courts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection