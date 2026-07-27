<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Book;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = Location::withCount('books')
            ->orderBy('shelf')
            ->orderBy('rack')
            ->get();

        return view('admin.locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.locations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shelf' => 'required|string|max:255',
            'rack' => 'required|string|max:255',
            'section' => 'nullable|string|max:255',
        ]);

        Location::create($validated);

        return redirect()->route('admin.location.index')->with('success', 'Storage location created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'shelf' => 'required|string|max:255',
            'rack' => 'required|string|max:255',
            'section' => 'nullable|string|max:255',
        ]);

        $location->update($validated);

        return redirect()->route('admin.location.index')->with('success', 'Storage location updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Location $location)
    {
        $newLocationId = $request->get('reassign_to');

        if ($newLocationId) {
            Book::where('location_id', $location->id)->update(['location_id' => $newLocationId]);
        }

        $location->delete();

        return redirect()->route('admin.location.index')->with('success', 'Storage location deleted successfully.');
    }
}
