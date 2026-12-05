@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<h1>Edit Category</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('categories.update', $category->id) }}">

        @csrf
        @method('PUT')

        <div>
            <label>Category Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $category->name) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description', $category->description) }}</textarea>
        </div>

        <br>

        <button type="submit">Update Category</button>

    </form>

    <br>

    <a href="{{ route('categories.index') }}">Back to Categories</a>
@endsection
