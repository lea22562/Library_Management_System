@extends('layouts.app')

@section('title', 'Add Category')

@section('content')
<h1>Add New Category</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('categories.store') }}">

        @csrf

        <div>
            <label>Category Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <br>

        <button type="submit">Save Category</button>

    </form>

    <br>

    <a href="{{ route('categories.index') }}">Back to Categories</a>
@endsection
