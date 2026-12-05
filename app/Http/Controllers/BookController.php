<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // Display all books
    
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Book::with(['category', 'authors', 'publisher']);

        if ($search) {
            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', "%{$search}%")
                ->orWhere('isbn', 'like', "%{$search}%")

                ->orWhereHas('authors', function ($authorQuery) use ($search) {
                    $authorQuery->where('name', 'like', "%{$search}%");
                })

                ->orWhereHas('category', function ($categoryQuery) use ($search) {
                    $categoryQuery->where('name', 'like', "%{$search}%");
                })

                ->orWhereHas('publisher', function ($publisherQuery) use ($search) {
                    $publisherQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        $books = $query->latest()->get();

        return view('books.index', compact('books', 'search'));
    }


    // Display the create form
    public function create()
    {
        $categories = Category::all();
        $authors = Author::all();
        $publishers = Publisher::all();

        return view('books.create', compact(
            'categories',
            'authors',
            'publishers'
        ));
    }

    // Save a new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:255', 'unique:books,isbn'],
            'category_id' => ['required', 'exists:categories,id'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'description' => ['nullable', 'string'],
            'authors' => ['required', 'array', 'min:1'],
            'authors.*' => ['required', 'distinct', 'exists:authors,id'],
        ]);

        $book = Book::create([
            'title' => $validated['title'],
            'isbn' => $validated['isbn'] ?? null,
            'category_id' => $validated['category_id'],
            'publisher_id' => $validated['publisher_id'] ?? null,
            'publication_year' => $validated['publication_year'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        // Connect selected authors to the book
        $book->authors()->sync($validated['authors']);

        return redirect()->route('books.index')
            ->with('success', 'Book created successfully.');
    }

    // Display one book (not used yet)
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // Display the edit form
    public function edit(Book $book)
    {
        $categories = Category::all();
        $authors = Author::all();
        $publishers = Publisher::all();

        $book->load('authors');

        return view('books.edit', compact(
            'book',
            'categories',
            'authors',
            'publishers'
        ));
    }

    // Update book information
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],
            'category_id' => ['required', 'exists:categories,id'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'description' => ['nullable', 'string'],
            'authors' => ['required', 'array', 'min:1'],
            'authors.*' => ['required', 'distinct', 'exists:authors,id'],
        ]);

        $book->update([
            'title' => $validated['title'],
            'isbn' => $validated['isbn'] ?? null,
            'category_id' => $validated['category_id'],
            'publisher_id' => $validated['publisher_id'] ?? null,
            'publication_year' => $validated['publication_year'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        $book->authors()->sync($validated['authors']);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    // Delete a book
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}