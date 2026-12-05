
@extends('layouts.app')

@section('title', 'Borrowing Management')

@section('content')
<h1>Borrowing Management</h1>

@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

<a href="{{ route('borrowings.create') }}">
    + Create New Borrowing
</a>

<br><br>

{{-- Search and filter --}}
<form method="GET" action="{{ route('borrowings.index') }}"
      style="margin-bottom: 20px;">

    <input
        type="text"
        name="search"
        placeholder="Search member name or code"
        value="{{ $search ?? '' }}"
    >

    <select name="status">
        <option value="">All statuses</option>
        <option value="active" @selected(($status ?? '') === 'active')>
            Active
        </option>
        <option value="completed" @selected(($status ?? '') === 'completed')>
            Completed
        </option>
    </select>

    <button type="submit">Search</button>

    <a href="{{ route('borrowings.index') }}">Reset</a>
</form>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Member</th>
            <th>Processed By</th>
            <th>Borrowed Date</th>
            <th>Books</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse($borrowings as $borrowing)
            <tr>
                <td>{{ $borrowing->id }}</td>

                <td>
                    {{ $borrowing->member->name }}
                    ({{ $borrowing->member->member_code }})
                </td>

                <td>
                    {{ $borrowing->processor->name }}
                </td>

                <td>
                    {{ $borrowing->borrowed_at->format('d M Y') }}
                </td>

                <td>
                    @foreach($borrowing->items as $item)
                        {{ $item->bookCopy->book->title }}
                        ({{ $item->bookCopy->barcode }})
                        <br>
                        Due:
                        {{ \Carbon\Carbon::parse($item->due_date)->format('d M Y') }}
                        <br><br>
                    @endforeach
                </td>

                <td>{{ ucfirst($borrowing->status) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    No borrowing records found.
                </td>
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
