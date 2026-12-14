<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-extrabold text-slate-800">SportConnect Portal</h2>
        <p class="text-xs text-slate-500">Sign in as Admin, Personal Coach, or Player</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="login-form">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('register') }}">
                Register new account
            </a>
        </div>

        <div class="mt-4">
            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg transition">
                Log In
            </button>
        </div>
    </form>

    <!-- Quick Demo Autofill Buttons -->
    <div class="mt-6 pt-4 border-t border-slate-200">
        <p class="text-xs font-semibold text-slate-400 uppercase text-center mb-2">Quick Demo Login (Password: password)</p>
        <div class="grid grid-cols-3 gap-2">
            <button type="button" onclick="fillDemo('admin@sportconnect.test')" class="py-1.5 px-2 bg-slate-800 text-white text-xs font-semibold rounded hover:bg-slate-700">
                Admin
            </button>
            <button type="button" onclick="fillDemo('coach@sportconnect.test')" class="py-1.5 px-2 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-500">
                Coach
            </button>
            <button type="button" onclick="fillDemo('player@sportconnect.test')" class="py-1.5 px-2 bg-emerald-600 text-white text-xs font-semibold rounded hover:bg-emerald-500">
                Player
            </button>
        </div>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</x-guest-layout>