@extends('layouts.app')

@section('title', 'Edit Author')

@section('content')
<h1>Edit Author</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('authors.update', $author->id) }}">

        @csrf
        @method('PUT')

        <div>
            <label>Author Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $author->name) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Biography:</label>
            <textarea name="biography">{{ old('biography', $author->biography) }}</textarea>
        </div>

        <br>

        <button type="submit">Update Author</button>

    </form>

    <br>

    <a href="{{ route('authors.index') }}">Back to Authors</a>
@endsection
