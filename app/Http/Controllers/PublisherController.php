<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    // Display all publishers
    public function index()
    {
        $publishers = Publisher::latest()->get();

        return view('publishers.index', compact('publishers'));
    }

    // Show create form
    public function create()
    {
        return view('publishers.create');
    }

    // Save publisher
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
        ]);

        Publisher::create($validated);

        return redirect()->route('publishers.index')
            ->with('success', 'Publisher created successfully.');
    }

    // Show one publisher (not used yet)
    public function show(Publisher $publisher)
    {
        return view('publishers.show', compact('publisher'));
    }

    // Show edit form
    public function edit(Publisher $publisher)
    {
        return view('publishers.edit', compact('publisher'));
    }

    // Update publisher
    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
        ]);

        $publisher->update($validated);

        return redirect()->route('publishers.index')
            ->with('success', 'Publisher updated successfully.');
    }

    // Delete publisher
    public function destroy(Publisher $publisher)
    {
        $publisher->delete();

        return redirect()->route('publishers.index')
            ->with('success', 'Publisher deleted successfully.');
    }
}