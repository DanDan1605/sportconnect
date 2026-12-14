<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function index(Request $request)
    {
        $query = Court::query();

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('area', 'like', '%' . $request->search . '%')
                  ->orWhere('sport_type', 'like', '%' . $request->search . '%');
            });
        }

        $courts = $query->latest()->get();

        return view('admin.courts.index', compact('courts'));
    }

    public function create()
    {
        return view('admin.courts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_type' => 'required|in:Futsal,Badminton,Volleyball',
            'state' => 'required|in:Kuala Lumpur,Selangor',
            'area' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'hourly_rate' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance',
        ]);

        Court::create($validated);

        return redirect()->route('admin.courts.index')
            ->with('success', 'Court added successfully.');
    }

    public function edit(Court $court)
    {
        return view('admin.courts.edit', compact('court'));
    }

    public function update(Request $request, Court $court)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_type' => 'required|in:Futsal,Badminton,Volleyball',
            'state' => 'required|in:Kuala Lumpur,Selangor',
            'area' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'hourly_rate' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance',
        ]);

        $court->update($validated);

        return redirect()->route('admin.courts.index')
            ->with('success', 'Court updated successfully.');
    }

    public function destroy(Court $court)
    {
        $court->delete();

        return redirect()->route('admin.courts.index')
            ->with('success', 'Court deleted successfully.');
    }
}