@extends('layouts.client')

@section('title', 'Rent Partner Court')

@section('content')
    <div class="max-w-2xl mx-auto bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="bg-emerald-900 text-white px-6 py-4 flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-bold text-emerald-300 tracking-wider">Standalone Court Reservation</span>
                <h1 class="text-xl font-extrabold mt-0.5">{{ $court->name }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-bold">{{ $court->sport_type }}</span>
        </div>

        <div class="p-8">
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400 mb-6">
                <span>Location: <strong class="text-slate-800 dark:text-slate-200">{{ $court->area }}, {{ $court->state }}</strong></span>
                <div class="flex items-center gap-3">
                    <a href="{{ $court->google_maps_url }}" target="_blank" class="text-sky-600 dark:text-sky-400 hover:underline font-semibold">Google Maps &nearr;</a>
                    <a href="{{ $court->waze_url }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">Waze &nearr;</a>
                    <button type="button"
                            onclick="openNearbyMedical({{ $court->id }}, @js($court->name))"
                            class="text-rose-600 dark:text-rose-400 hover:underline font-semibold">
                            + Nearby Medical
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('client.courts.confirm', $court) }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Booking Date</label>
                        <input type="date" name="booking_date" value="{{ old('booking_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required
                               class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Start Time</label>
                        <select name="start_time" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                            <option value="08:00 AM">08:00 AM</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="05:00 PM">05:00 PM</option>
                            <option value="08:00 PM" selected>08:00 PM</option>
                            <option value="10:00 PM">10:00 PM</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Duration (Hours)</label>
                        <select id="duration_hours" name="duration_hours" onchange="recalcCourtTotal()"
                                class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                            <option value="1">1 Hour</option>
                            <option value="2" selected>2 Hours</option>
                            <option value="3">3 Hours</option>
                            <option value="4">4 Hours</option>
                        </select>
                    </div>
                </div>

                <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-5 space-y-3 text-sm border border-slate-200 dark:border-slate-700">
                    <div class="flex justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Hourly Court Rate</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-100">RM {{ number_format($court->hourly_rate, 2) }} / hr</span>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-sm">
                            <option value="FPX Online Banking">FPX Online Banking</option>
                            <option value="Touch 'n Go eWallet">Touch 'n Go eWallet</option>
                            <option value="DuitNow QR">DuitNow QR</option>
                        </select>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex justify-between text-base">
                        <span class="font-bold text-slate-800 dark:text-white">Total Court Rental</span>
                        <span id="court-total" class="font-extrabold text-emerald-600 dark:text-emerald-400">
                            RM {{ number_format($court->hourly_rate * 2, 2) }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="flex-1 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl transition">
                        Confirm & Reserve Full Court
                    </button>
                    <a href="{{ route('client.explore') }}" class="px-5 py-3 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-sm rounded-xl">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const hourlyRate = {{ (float) $court->hourly_rate }};
        function recalcCourtTotal() {
            const hrs = parseInt(document.getElementById('duration_hours').value || '1', 10);
            document.getElementById('court-total').textContent = 'RM ' + (hourlyRate * hrs).toFixed(2);
        }
    </script>
@endsection