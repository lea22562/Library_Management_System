@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<h1>Edit Book</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('books.update', $book->id) }}">

        @csrf
        @method('PUT')

        <div>
            <label>Book Title:</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $book->title) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>ISBN:</label>
            <input
                type="text"
                name="isbn"
                value="{{ old('isbn', $book->isbn) }}"
            >
        </div>

        <br>

        <div>
            <label>Category:</label>

            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id', $book->category_id) == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Authors:</label>

            <select name="authors[]" multiple required size="5">
                @foreach ($authors as $author)
                    <option
                        value="{{ $author->id }}"
                        @selected(
                            in_array(
                                $author->id,
                                old('authors', $book->authors->pluck('id')->toArray())
                            )
                        )
                    >
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>

            <p>Hold Ctrl (Windows) to select multiple authors.</p>
        </div>

        <br>

        <div>
            <label>Publisher:</label>

            <select name="publisher_id">
                <option value="">Select Publisher (Optional)</option>

                @foreach ($publishers as $publisher)
                    <option
                        value="{{ $publisher->id }}"
                        @selected(old('publisher_id', $book->publisher_id) == $publisher->id)
                    >
                        {{ $publisher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Publication Year:</label>
            <input
                type="number"
                name="publication_year"
                value="{{ old('publication_year', $book->publication_year) }}"
                min="1000"
                max="{{ date('Y') }}"
            >
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description', $book->description) }}</textarea>
        </div>

        <br>

        <button type="submit">Update Book</button>

    </form>

    <br>

    <a href="{{ route('books.index') }}">Back to Books</a>
@endsection
