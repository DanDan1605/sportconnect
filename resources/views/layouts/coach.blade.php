<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportConnect Coach - @yield('title', 'Dashboard')</title>
    <script>
        if (localStorage.getItem('sc_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-sans antialiased text-slate-800 dark:text-slate-100 transition-colors">
    @php
        $coach = Auth::guard('coach')->user();
        $rejectedCount = \App\Models\Tournament::where('coach_id', $coach->id)->where('status', 'rejected')->count();
    @endphp

    <div class="min-h-screen flex">
        <!-- Coach Sidebar -->
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col shrink-0">
            <div class="px-6 py-5 border-b border-slate-800">
                <a href="{{ route('coach.dashboard') }}" class="text-xl font-extrabold tracking-tight text-amber-400">
                    SPORT<span class="text-white">CONNECT</span>
                </a>
                <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold mt-1">Coach Studio</p>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1 text-sm">
                <a href="{{ route('coach.dashboard') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('coach.dashboard') ? 'bg-amber-500/20 text-amber-300' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('coach.sessions.index') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('coach.sessions.*') ? 'bg-amber-500/20 text-amber-300' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>My Sessions</span>
                </a>

                <a href="{{ route('coach.tournaments.index') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('coach.tournaments.*') ? 'bg-amber-500/20 text-amber-300' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Tournaments</span>
                    @if ($rejectedCount > 0)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-500 text-white">{{ $rejectedCount }} Fix</span>
                    @endif
                </a>

                <a href="{{ route('coach.profile.edit') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('coach.profile.*') ? 'bg-amber-500/20 text-amber-300' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Profile & Credentials</span>
                </a>

                <div class="pt-5 mt-5 border-t border-slate-800">
                    <p class="px-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-2">Secondary View</p>
                    <a href="{{ route('client.explore') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-semibold text-emerald-400 hover:bg-slate-800 transition">
                        <span>Browse Player Matches &nearr;</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-slate-800 space-y-3">
                <div class="text-xs">
                    <p class="font-bold text-white truncate">{{ $coach->name }}</p>
                    <p class="text-slate-400">{{ $coach->sport_specialty }} &bull; {{ $coach->skill_tier }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $coach->is_verified ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                        {{ $coach->is_verified ? 'Verified Coach ✓' : 'Pending Verification' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg border border-slate-700 text-xs font-semibold text-slate-300 hover:bg-slate-800 transition">
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-8 h-16 flex items-center justify-between">
                <h1 class="text-lg font-extrabold text-slate-900 dark:text-white">@yield('header', 'Coach Dashboard')</h1>
                <button type="button" onclick="toggleTheme()"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <span class="dark:hidden">Night Mode</span>
                    <span class="hidden dark:inline">Light Mode</span>
                </button>
            </header>

            <main class="flex-1 p-8 max-w-6xl w-full mx-auto">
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
        </div>
    </div>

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