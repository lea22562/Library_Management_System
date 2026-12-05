@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')
<h1>Category Management</h1>

    <p>Welcome, {{ Auth::user()->name }}</p>

    <a href="{{ route('categories.create') }}">+ Add New Category</a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($categories->count() > 0)

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description ?? 'No description' }}</td>

                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('categories.destroy', $category->id) }}"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this category?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <p>No categories found. Please add your first category.</p>
    @endif

    <br>

    <a href="{{ Auth::user()->role === 'admin'
        ? route('admin.dashboard')
        : route('librarian.dashboard') }}">
        Back to Dashboard
    </a>
@endsection
