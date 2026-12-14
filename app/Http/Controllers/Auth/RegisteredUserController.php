<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Player;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_type' => ['required', 'in:player,coach'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email', 'unique:players,email', 'unique:coaches,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'preferred_sport' => ['required', 'in:Futsal,Badminton,Volleyball'],
            'skill_tier' => ['required', 'in:Beginner,Intermediate,Advanced,National'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        Auth::guard('web')->logout();
        Auth::guard('coach')->logout();
        Auth::guard('player')->logout();

        if ($validated['account_type'] === 'coach') {
            $coach = Coach::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'sport_specialty' => $validated['preferred_sport'],
                'skill_tier' => $validated['skill_tier'],
                'coaching_rate' => 50.00,
                'is_verified' => false,
            ]);

            event(new Registered($coach));
            Auth::guard('coach')->login($coach);
        } else {
            $player = Player::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'preferred_sport' => $validated['preferred_sport'],
                'skill_tier' => $validated['skill_tier'],
            ]);

            event(new Registered($player));
            Auth::guard('player')->login($player);
        }

        $request->session()->regenerate();

        return redirect()->route('client.explore');
    }
}