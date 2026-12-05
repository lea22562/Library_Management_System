@extends('layouts.app')

@section('title', 'Book Management')

@section('content')
<h1>Book Management</h1>
    <form method="GET" action="{{ route('books.index') }}"
        style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">

        <input
            type="text"
            name="search"
            value="{{ $search ?? '' }}"
            placeholder="Search title, ISBN, author, category..."
            style="max-width:400px;"
        >

        <button type="submit">Search</button>

        <a href="{{ route('books.index') }}">Clear</a>

    </form>

    <p>Welcome, {{ Auth::user()->name }}</p>

    <a href="{{ route('books.create') }}">+ Add New Book</a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($books->count() > 0)

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Authors</th>
                    <th>Publisher</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->isbn ?? 'N/A' }}</td>
                        <td>{{ $book->category->name }}</td>

                        <td>
                            @foreach ($book->authors as $author)
                                {{ $author->name }}<br>
                            @endforeach
                        </td>

                        <td>{{ $book->publisher->name ?? 'N/A' }}</td>
                        <td>{{ $book->publication_year ?? 'N/A' }}</td>

                        <td>
                            <a href="{{ route('books.edit', $book->id) }}">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('books.destroy', $book->id) }}"
                                style="display:inline;"
                                onsubmit="return confirm('Delete this book?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <p>No books found. Please register your first book.</p>
    @endif

    <br>

    <a href="{{ Auth::user()->role === 'admin'
        ? route('admin.dashboard')
        : route('librarian.dashboard') }}">
        Back to Dashboard
    </a>
@endsection
