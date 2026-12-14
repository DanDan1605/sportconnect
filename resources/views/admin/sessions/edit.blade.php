@extends('layouts.admin')

@section('title', 'Edit Session')
@section('header', 'Edit Session')

@section('content')
    <div class="max-w-3xl bg-white p-8 rounded-xl shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('admin.sessions.update', $session) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Session Title</label>
                <input type="text" name="title" value="{{ old('title', $session->title) }}" required
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Select Court</label>
                    <select name="court_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach ($courts as $court)
                            <option value="{{ $court->id }}" {{ $session->court_id == $court->id ? 'selected' : '' }}>
                                {{ $court->name }} ({{ $court->state }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Assign Coach (Optional)</label>
                    <select name="coach_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- No Coach (Casual / Host Match) --</option>
                        @foreach ($coaches as $coach)
                            <option value="{{ $coach->id }}" {{ $session->coach_id == $coach->id ? 'selected' : '' }}>
                                {{ $coach->name }} ({{ $coach->sport_specialty }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Venue Full Address</label>
                <input type="text" name="address" value="{{ old('address', $session->address) }}" required
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Match Mode</label>
                    <select name="mode" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="Funplay" {{ $session->mode === 'Funplay' ? 'selected' : '' }}>Funplay</option>
                        <option value="Skill-Leveled" {{ $session->mode === 'Skill-Leveled' ? 'selected' : '' }}>Skill-Leveled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Skill Tier</label>
                    <select name="skill_tier" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (['Beginner', 'Intermediate', 'Advanced', 'National'] as $tier)
                            <option value="{{ $tier }}" {{ $session->skill_tier === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Price per Slot (RM)</label>
                    <input type="number" step="0.01" name="price_per_slot" value="{{ old('price_per_slot', $session->price_per_slot) }}" required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Max Players</label>
                    <input type="number" name="max_players" value="{{ old('max_players', $session->max_players) }}" required
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (['open', 'full', 'completed'] as $status)
                            <option value="{{ $status }}" {{ $session->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Session Date & Time</label>
                <input type="datetime-local" name="session_date" value="{{ old('session_date', $session->session_date->format('Y-m-d\TH:i')) }}" required
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
                    Update Session
                </button>
                <a href="{{ route('admin.sessions.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection