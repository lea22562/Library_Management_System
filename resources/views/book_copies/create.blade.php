@extends('layouts.app')

@section('title', 'Add Physical Book Copy')

@section('content')
<h1>Add Physical Book Copy</h1>

    <form action="{{ route('book-copies.store') }}" method="POST">
        @csrf

        <label>Select Book:</label>
        <select name="book_id" required>
            <option value="">-- Select a Book --</option>

            @foreach($books as $book)
                <option value="{{ $book->id }}"
                    {{ old('book_id') == $book->id ? 'selected' : '' }}>
                    {{ $book->title }}
                </option>
            @endforeach
        </select>
        @error('book_id')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Barcode:</label>
        <input type="text" name="barcode"
               value="{{ old('barcode') }}" required>
        @error('barcode')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Shelf Location:</label>
        <input type="text" name="shelf_location"
               value="{{ old('shelf_location') }}"
               placeholder="Example: A-01">
        @error('shelf_location')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Condition:</label>
        <select name="condition" required>
            <option value="good">Good</option>
            <option value="fair">Fair</option>
            <option value="poor">Poor</option>
        </select>
        @error('condition')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Acquired Date:</label>
        <input type="date" name="acquired_at"
               value="{{ old('acquired_at') }}">
        @error('acquired_at')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Save Physical Copy</button>
    </form>

    <br>

    <a href="{{ route('book-copies.index') }}">Back to Copies</a>
@endsection
