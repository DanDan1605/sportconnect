@extends('layouts.admin')

@section('title', 'Edit Court')
@section('header', 'Edit Court: ' . $court->name)

@section('content')
    <div class="max-w-2xl bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
        <form method="POST" action="{{ route('admin.courts.update', $court) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Court Name</label>
                <input type="text" name="name" value="{{ old('name', $court->name) }}" required
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Sport Type</label>
                    <select name="sport_type" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        @foreach (['Futsal', 'Badminton', 'Volleyball'] as $sport)
                            <option value="{{ $sport }}" {{ $court->sport_type === $sport ? 'selected' : '' }}>{{ $sport }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Hourly Rate (RM)</label>
                    <input type="number" step="0.01" name="hourly_rate" value="{{ old('hourly_rate', $court->hourly_rate) }}" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">State</label>
                    <select name="state" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                        <option value="Kuala Lumpur" {{ $court->state === 'Kuala Lumpur' ? 'selected' : '' }}>Kuala Lumpur</option>
                        <option value="Selangor" {{ $court->state === 'Selangor' ? 'selected' : '' }}>Selangor</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Area / District</label>
                    <input type="text" name="area" value="{{ old('area', $court->area) }}" required
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Street Address</label>
                <input type="text" name="address" value="{{ old('address', $court->address) }}"
                       class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Latitude (Optional)</label>
                    <input type="text" name="latitude" value="{{ old('latitude', $court->latitude) }}"
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Longitude (Optional)</label>
                    <input type="text" name="longitude" value="{{ old('longitude', $court->longitude) }}"
                           class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    <option value="available" {{ $court->status === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="maintenance" {{ $court->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
                    Update Court
                </button>
                <a href="{{ route('admin.courts.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-lg">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection