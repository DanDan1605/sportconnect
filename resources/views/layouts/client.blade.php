<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportConnect - @yield('title', 'Explore Matches & Courts')</title>
    <script>
        if (localStorage.getItem('sc_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-sans antialiased text-slate-800 dark:text-slate-100 transition-colors">
    @php
        $isCoach = Auth::guard('coach')->check();
        $currentUser = $isCoach ? Auth::guard('coach')->user() : Auth::guard('player')->user();
        $accountType = $isCoach ? 'Personal Coach' : 'Player';
        $userSport = $isCoach ? $currentUser->sport_specialty : $currentUser->preferred_sport;
    @endphp

    <nav class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-5">
                <a href="{{ route('client.explore') }}" class="text-xl font-extrabold tracking-tight text-emerald-600 dark:text-emerald-400">
                    SPORT<span class="text-slate-900 dark:text-white">CONNECT</span>
                </a>
                <a href="{{ route('client.explore') }}"
                   class="text-sm font-semibold transition {{ request()->routeIs('client.explore') ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-600' }}">
                    Explore
                </a>
                <a href="{{ route('client.tournaments.index') }}"
                   class="text-sm font-semibold transition {{ request()->routeIs('client.tournaments.*') ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-600' }}">
                    Tournaments
                </a>
                <a href="{{ route('client.bookings') }}"
                   class="text-sm font-semibold transition {{ request()->routeIs('client.bookings') ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-600' }}">
                    My Bookings
                </a>
                @if ($isCoach)
                    <a href="{{ route('coach.dashboard') }}"
                       class="px-3 py-1 rounded-lg bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 text-xs font-bold hover:opacity-90">
                        &larr; Coach Studio
                    </a>
                @else
                    <a href="{{ route('client.profile.edit') }}"
                       class="text-sm font-semibold transition {{ request()->routeIs('client.profile.*') ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-600' }}">
                        My Profile
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleTheme()"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <span class="dark:hidden">Night Mode</span>
                    <span class="hidden dark:inline">Light Mode</span>
                </button>

                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $currentUser->name }}</p>
                    <p class="text-[11px] text-emerald-600 dark:text-emerald-400 font-medium">
                        {{ $accountType }} &bull; {{ $userSport }} ({{ $currentUser->skill_tier }})
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-300 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            localStorage.setItem('sc_theme', html.classList.contains('dark') ? 'dark' : 'light');
        }
    </script>
    @include('components.nearby-medical-modal')
</body>
</html>