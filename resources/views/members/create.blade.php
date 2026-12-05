@extends('layouts.app')

@section('title', 'Register Member')

@section('content')
<h1>Register New Member</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('members.store') }}">
        @csrf

        <div>
            <label>Full Name: *</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <br>

        <div>
            <label>Phone:</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>
        <br>

        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>
        <br>

        <div>
            <label>Address:</label><br>
            <textarea name="address" rows="3">{{ old('address') }}</textarea>
        </div>
        <br>

        <div>
            <label>Grade: *</label><br>
            <select name="grade" required>
                @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $g)
                    <option value="{{ $g }}" @selected(old('grade', 'F') === $g)>
                        Grade {{ $g }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label>Joined Date:</label><br>
            <input type="date" name="joined_at" value="{{ old('joined_at', date('Y-m-d')) }}">
        </div>
        <br>

        <button type="submit">Register Member</button>
    </form>

    <br>
    <a href="{{ route('members.index') }}">Back to Members</a>
@endsection
