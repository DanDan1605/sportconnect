<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportConnect Admin - @yield('title', 'Dashboard')</title>
    <script>
        if (localStorage.getItem('sc_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 dark:bg-slate-950 font-sans antialiased text-slate-800 dark:text-slate-100 transition-colors">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between shrink-0 border-r border-slate-800">
            <div>
                <div class="p-6 border-b border-slate-800">
                    <span class="text-xl font-extrabold tracking-tight text-emerald-400">SPORT<span class="text-white">CONNECT</span></span>
                    <p class="text-xs text-slate-400 mt-1">Web Admin Portal (KL & Selangor)</p>
                </div>

                <nav class="p-4 space-y-1.5">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Dashboard Overview
                    </a>
                    <a href="{{ route('admin.courts.index') }}"
                       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.courts.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Courts Management
                    </a>
                    <a href="{{ route('admin.sessions.index') }}"
                       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.sessions.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Match & Coaching Sessions
                    </a>
                       @php $pendingTournaments = \App\Models\Tournament::where('status', 'pending')->count(); @endphp
                    <a href="{{ route('admin.tournaments.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.tournaments.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Tournaments</span>
                        @if ($pendingTournaments > 0)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-400 text-slate-900">{{ $pendingTournaments }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.bookings.index') }}"
                       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.bookings.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Bookings & Payments
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Users & Coaches
                    </a>
                    <a href="{{ route('admin.api.index') }}"
                       class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.api.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Flutter API Explorer
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800">
                <div class="mb-3 px-2">
                    <p class="text-sm font-semibold text-white">{{ Auth::guard('web')->user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ Auth::guard('web')->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded-lg text-sm text-rose-400 hover:bg-slate-800 font-medium transition">
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-8 py-4 flex items-center justify-between">
                <h1 class="text-xl font-bold text-slate-800 dark:text-white">@yield('header', 'Dashboard')</h1>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleTheme()"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <span class="dark:hidden">Night Mode</span>
                        <span class="hidden dark:inline">Light Mode</span>
                    </button>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300">
                        Role: System Admin
                    </span>
                </div>
            </header>

            <main class="p-8 flex-1">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-sm font-medium">
                        {{ session('success') }}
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
</body>
</html>