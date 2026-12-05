@extends('layouts.app')

@section('title', 'Add Publisher')

@section('content')
<h1>Add New Publisher</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('publishers.store') }}">
        @csrf

        <div>
            <label>Publisher Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Address:</label>
            <textarea name="address">{{ old('address') }}</textarea>
        </div>

        <br>

        <div>
            <label>Phone:</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone') }}"
            >
        </div>

        <br>

        <button type="submit">Save Publisher</button>
    </form>

    <br>

    <a href="{{ route('publishers.index') }}">Back to Publishers</a>
@endsection
