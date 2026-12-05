
@extends('layouts.app')

@section('title', 'Edit Physical Book Copy')

@section('content')
<h1>Edit Physical Book Copy</h1>

<p>
    <strong>Book:</strong> {{ $bookCopy->book->title }}
</p>

<p>
    <strong>Barcode:</strong> {{ $bookCopy->barcode }}
</p>

<form action="{{ route('book-copies.update', $bookCopy) }}"
      method="POST">

    @csrf
    @method('PUT')

    {{-- Shelf Location --}}
    <label>Shelf Location:</label>
    <input
        type="text"
        name="shelf_location"
        value="{{ old('shelf_location', $bookCopy->shelf_location) }}"
    >

    @error('shelf_location')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    {{-- Book Condition --}}
    <label>Condition:</label>
    <select name="condition" required>
        @foreach(['good', 'fair', 'poor'] as $condition)
            <option value="{{ $condition }}"
                @selected(old('condition', $bookCopy->condition) === $condition)>
                {{ ucfirst($condition) }}
            </option>
        @endforeach
    </select>

    @error('condition')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    {{-- Copy Status --}}
    <label>Status:</label>

    @if($bookCopy->status === 'borrowed')
        <p style="color: blue;">
            Borrowed – process the book return before changing its status.
        </p>
        <input type="hidden" name="status" value="borrowed">
    @else
        <select name="status" required>
            @foreach(['available', 'damaged', 'lost'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $bookCopy->status) === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    @endif

    @error('status')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">Update Copy</button>

</form>

<br>

<a href="{{ route('book-copies.index') }}">Back to Copies</a>

@endsection
