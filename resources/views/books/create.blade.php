@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
<h1>Register New Book</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('books.store') }}">

        @csrf

        <div>
            <label>Book Title:</label>
            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                required
            >
        </div>

        <br>

        <div>
            <label>ISBN:</label>
            <input
                type="text"
                name="isbn"
                value="{{ old('isbn') }}"
            >
        </div>

        <br>

        <div>
            <label>Category:</label>

            <select name="category_id" required>
                <option value="">Select Category</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)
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
                        @selected(in_array($author->id, old('authors', [])))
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
                        @selected(old('publisher_id') == $publisher->id)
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
                value="{{ old('publication_year') }}"
                min="1000"
                max="{{ date('Y') }}"
            >
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <br>

        <button type="submit">Save Book</button>

    </form>

    <br>

    <a href="{{ route('books.index') }}">Back to Books</a>
@endsection
