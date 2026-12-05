@extends('layouts.app')

@section('title', 'Create Borrowing')

@section('content')
<h1>Create New Borrowing</h1>

    @if($errors->any())
        <div style="color: red;">
            <strong>Please fix these errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <h3>1. Select Member</h3>

        <select name="member_id" required>
            <option value="">-- Select Member --</option>

            @foreach($members as $member)
                <option value="{{ $member->id }}"
                    {{ old('member_id') == $member->id ? 'selected' : '' }}>
                    {{ $member->member_code }} -
                    {{ $member->name }} -
                    Grade {{ $member->grade }}
                </option>
            @endforeach
        </select>

        <h3>2. Select Physical Book Copies</h3>

        <p>You can select multiple copies.</p>

        @forelse($copies as $copy)
            <div>
                <label>
                    <input
                        type="checkbox"
                        name="book_copies[]"
                        value="{{ $copy->id }}"
                        {{ in_array($copy->id, old('book_copies', [])) ? 'checked' : '' }}
                    >

                    {{ $copy->book->title }}
                    | Barcode: {{ $copy->barcode }}
                    | Shelf: {{ $copy->shelf_location ?? 'Not assigned' }}
                </label>
            </div>
        @empty
            <p>No available physical book copies.</p>
        @endforelse

        <h3>3. Borrowing Period</h3>

        <p>Standard borrowing period: <strong>7 days</strong>.</p>

        <p>The system automatically calculates the due date.</p>

        <br>

        <button type="submit"
            onclick="return confirm('Confirm this borrowing?')">
            Confirm Borrowing
        </button>

    </form>

    <br>

    <a href="{{ route('borrowings.index') }}">
        Back to Borrowing History
    </a>
@endsection
