@extends('layouts.app')

@section('title', 'Edit Publisher')

@section('content')
<h1>Edit Publisher</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('publishers.update', $publisher->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Publisher Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $publisher->name) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Address:</label>
            <textarea name="address">{{ old('address', $publisher->address) }}</textarea>
        </div>

        <br>

        <div>
            <label>Phone:</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone', $publisher->phone) }}"
            >
        </div>

        <br>

        <button type="submit">Update Publisher</button>
    </form>

    <br>

    <a href="{{ route('publishers.index') }}">Back to Publishers</a>
@endsection
