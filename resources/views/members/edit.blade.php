@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
<h1>Edit Member — {{ $member->member_code }}</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('members.update', $member) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Member Code:</label><br>
            <strong>{{ $member->member_code }}</strong>
            <small>(cannot be changed)</small>
        </div>
        <br>

        <div>
            <label>Full Name: *</label><br>
            <input type="text" name="name" value="{{ old('name', $member->name) }}" required>
        </div>
        <br>

        <div>
            <label>Phone:</label><br>
            <input type="text" name="phone" value="{{ old('phone', $member->phone) }}">
        </div>
        <br>

        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email', $member->email) }}">
        </div>
        <br>

        <div>
            <label>Address:</label><br>
            <textarea name="address" rows="3">{{ old('address', $member->address) }}</textarea>
        </div>
        <br>

        <div>
            <label>Grade: *</label><br>
            <select name="grade" required>
                @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $g)
                    <option value="{{ $g }}" @selected(old('grade', $member->grade) === $g)>
                        Grade {{ $g }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label>Joined Date:</label><br>
            <input
                type="date"
                name="joined_at"
                value="{{ old('joined_at', $member->joined_at?->format('Y-m-d')) }}"
            >
        </div>
        <br>

        <div>
            <label>Current Status:</label><br>
            <strong>{{ ucfirst($member->status) }}</strong>
            <small>(change status from the member detail page)</small>
        </div>
        <br>

        <button type="submit">Update Member</button>
    </form>

    <br>
    <a href="{{ route('members.show', $member) }}">View Details</a> |
    <a href="{{ route('members.index') }}">Back to Members</a>
@endsection
