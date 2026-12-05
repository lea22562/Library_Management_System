@extends('layouts.app')

@section('title', 'Add Author')

@section('content')
<h1>Add New Author</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('authors.store') }}">

        @csrf

        <div>
            <label>Author Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Biography:</label>
            <textarea name="biography">{{ old('biography') }}</textarea>
        </div>

        <br>

        <button type="submit">Save Author</button>

    </form>

    <br>

    <a href="{{ route('authors.index') }}">Back to Authors</a>
@endsection
