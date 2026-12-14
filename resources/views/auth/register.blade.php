<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-extrabold text-slate-800">Create SportConnect Account</h2>
        <p class="text-xs text-slate-500">Set your role, preferred sport, and skill level for matchmaking</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="account_type" value="Register As" />
            <select id="account_type" name="account_type" required
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                <option value="player" {{ old('account_type') === 'player' ? 'selected' : '' }}>Participant / Casual Player</option>
                <option value="coach" {{ old('account_type') === 'coach' ? 'selected' : '' }}>Personal Coach / Trainer</option>
            </select>
            <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" value="Phone Number" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" placeholder="012-3456789" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
            <div>
                <x-input-label for="preferred_sport" value="Preferred Sport" />
                <select id="preferred_sport" name="preferred_sport" required
                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    <option value="Badminton" {{ old('preferred_sport') === 'Badminton' ? 'selected' : '' }}>Badminton</option>
                    <option value="Futsal" {{ old('preferred_sport') === 'Futsal' ? 'selected' : '' }}>Futsal</option>
                    <option value="Volleyball" {{ old('preferred_sport') === 'Volleyball' ? 'selected' : '' }}>Volleyball</option>
                </select>
                <x-input-error :messages="$errors->get('preferred_sport')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="skill_tier" value="Skill Level" />
                <select id="skill_tier" name="skill_tier" required
                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    <option value="Beginner" {{ old('skill_tier') === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="Intermediate" {{ old('skill_tier') === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="Advanced" {{ old('skill_tier') === 'Advanced' ? 'selected' : '' }}>Advanced</option>
                    <option value="National" {{ old('skill_tier') === 'National' ? 'selected' : '' }}>National / SUKMA</option>
                </select>
                <x-input-error :messages="$errors->get('skill_tier')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                Already registered?
            </a>

            <button type="submit" class="ms-4 px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
                Register
            </button>
        </div>
    </form>
</x-guest-layout>