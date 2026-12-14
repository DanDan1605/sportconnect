<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $playerQuery = Player::withCount('bookings');
        $coachQuery = Coach::withCount('bookings');

        if ($request->filled('search')) {
            $search = $request->search;
            $playerQuery->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            $coachQuery->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        if ($request->filled('sport')) {
            $playerQuery->where('preferred_sport', $request->sport);
            $coachQuery->where('sport_specialty', $request->sport);
        }

        if ($request->filled('skill_tier')) {
            $playerQuery->where('skill_tier', $request->skill_tier);
            $coachQuery->where('skill_tier', $request->skill_tier);
        }

        $players = $playerQuery->latest()->get();
        $coaches = $coachQuery->latest()->get();

        return view('admin.users.index', compact('players', 'coaches'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_type' => 'required|in:player,coach',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email|unique:players,email|unique:coaches,email',
            'phone' => 'nullable|string|max:20',
            'preferred_sport' => 'required|in:Futsal,Badminton,Volleyball',
            'skill_tier' => 'required|in:Beginner,Intermediate,Advanced,National',
            'coaching_rate' => 'nullable|numeric|min:0',
            'is_verified' => 'nullable|boolean',
            'password' => 'required|string|min:6',
        ]);

        if ($validated['account_type'] === 'coach') {
            Coach::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'sport_specialty' => $validated['preferred_sport'],
                'skill_tier' => $validated['skill_tier'],
                'coaching_rate' => $validated['coaching_rate'] ?? 50.00,
                'is_verified' => $request->boolean('is_verified'),
                'password' => Hash::make($validated['password']),
            ]);
        } else {
            Player::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'preferred_sport' => $validated['preferred_sport'],
                'skill_tier' => $validated['skill_tier'],
                'password' => Hash::make($validated['password']),
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', ucfirst($validated['account_type']) . ' account created successfully.');
    }

    public function edit(string $type, int $id)
    {
        abort_unless(in_array($type, ['player', 'coach']), 404);

        $record = $type === 'coach' ? Coach::findOrFail($id) : Player::findOrFail($id);

        return view('admin.users.edit', compact('type', 'record'));
    }

    public function update(Request $request, string $type, int $id)
    {
        abort_unless(in_array($type, ['player', 'coach']), 404);

        $record = $type === 'coach' ? Coach::findOrFail($id) : Player::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
                $type === 'player' ? Rule::unique('players', 'email')->ignore($record->id) : 'unique:players,email',
                $type === 'coach' ? Rule::unique('coaches', 'email')->ignore($record->id) : 'unique:coaches,email',
            ],
            'phone' => 'nullable|string|max:20',
            'preferred_sport' => 'required|in:Futsal,Badminton,Volleyball',
            'skill_tier' => 'required|in:Beginner,Intermediate,Advanced,National',
            'coaching_rate' => 'nullable|numeric|min:0',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'skill_tier' => $validated['skill_tier'],
        ];

        if ($type === 'coach') {
            $data['sport_specialty'] = $validated['preferred_sport'];
            $data['coaching_rate'] = $validated['coaching_rate'] ?? $record->coaching_rate;
            $data['is_verified'] = $request->boolean('is_verified');
        } else {
            $data['preferred_sport'] = $validated['preferred_sport'];
        }

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $record->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', ucfirst($type) . ' profile updated successfully.');
    }

    public function toggleVerify(Coach $coach)
    {
        $coach->update(['is_verified' => ! $coach->is_verified]);

        return redirect()->route('admin.users.index')
            ->with('success', $coach->name . ' verification status updated.');
    }

    public function destroy(string $type, int $id)
    {
        abort_unless(in_array($type, ['player', 'coach']), 404);

        $record = $type === 'coach' ? Coach::findOrFail($id) : Player::findOrFail($id);
        $record->delete();

        return redirect()->route('admin.users.index')
            ->with('success', ucfirst($type) . ' deleted from the system.');
    }
}