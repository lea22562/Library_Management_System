<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // Display all authors
    public function index()
    {
        $authors = Author::latest()->get();

        return view('authors.index', compact('authors'));
    }

    // Display the create form
    public function create()
    {
        return view('authors.create');
    }

    // Save a new author
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'biography' => ['nullable', 'string'],
        ]);

        Author::create($validated);

        return redirect()->route('authors.index')
            ->with('success', 'Author created successfully.');
    }

    // Display one author (not used yet)
    public function show(Author $author)
    {
        return view('authors.show', compact('author'));
    }

    // Display the edit form
    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    // Update an author
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'biography' => ['nullable', 'string'],
        ]);

        $author->update($validated);

        return redirect()->route('authors.index')
            ->with('success', 'Author updated successfully.');
    }

    // Delete an author
    public function destroy(Author $author)
    {
        $author->delete();

        return redirect()->route('authors.index')
            ->with('success', 'Author deleted successfully.');
    }
}