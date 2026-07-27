<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Models\Book;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $publishers = Publisher::withCount('books')
            ->orderBy('name')
            ->get();

        return view('admin.publishers.index', compact('publishers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.publishers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        Publisher::create($validated);

        return redirect()->route('admin.publisher.index')->with('success', 'Publisher created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publisher $publisher)
    {
        return view('admin.publishers.edit', compact('publisher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        $publisher->update($validated);

        return redirect()->route('admin.publisher.index')->with('success', 'Publisher updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Publisher $publisher)
    {
        $newPublisherId = $request->get('reassign_to');

        if ($newPublisherId) {
            Book::where('publisher_id', $publisher->id)->update(['publisher_id' => $newPublisherId]);
        }

        $publisher->delete();

        return redirect()->route('admin.publisher.index')->with('success', 'Publisher deleted successfully.');
    }
}
