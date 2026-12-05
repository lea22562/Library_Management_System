
@extends('layouts.app')

@section('title', 'Physical Book Copies')

@section('content')
<h1>Physical Book Copies</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif


@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

<a href="{{ route('book-copies.create') }}">
    + Add Physical Copy
</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Book Title</th>
            <th>Barcode</th>
            <th>Status</th>
            <th>Condition</th>
            <th>Shelf Location</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($copies as $copy)
            <tr>
                <td>{{ $copy->id }}</td>
                <td>{{ $copy->book->title }}</td>
                <td>{{ $copy->barcode }}</td>

                <td>
                    @if($copy->status === 'available')
                        <span style="color: green;">Available</span>
                    @elseif($copy->status === 'borrowed')
                        <span style="color: blue;">Borrowed</span>
                    @elseif($copy->status === 'lost')
                        <span style="color: red;">Lost</span>
                    @elseif($copy->status === 'damaged')
                        <span style="color: orange;">Damaged</span>
                    @endif
                </td>

                <td>{{ ucfirst($copy->condition) }}</td>
                <td>{{ $copy->shelf_location ?? '-' }}</td>

                <td>
                    <a href="{{ route('book-copies.edit', $copy) }}">
                        Edit
                    </a>

                    @if($copy->status !== 'borrowed')
                        |
                        <form
                            action="{{ route('book-copies.destroy', $copy) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Delete this copy?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No physical book copies found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

<a href="{{ Auth::user()->role === 'admin'
    ? route('admin.dashboard')
    : route('librarian.dashboard') }}">
    Back to Dashboard
</a>

@endsection
