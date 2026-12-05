@extends('layouts.app')

@section('title', 'Author Management')

@section('content')
<h1>Author Management</h1>

    <p>Welcome, {{ Auth::user()->name }}</p>

    <a href="{{ route('authors.create') }}">+ Add New Author</a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($authors->count() > 0)

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Author Name</th>
                    <th>Biography</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($authors as $author)
                    <tr>
                        <td>{{ $author->id }}</td>
                        <td>{{ $author->name }}</td>
                        <td>{{ $author->biography ?? 'No biography' }}</td>

                        <td>
                            <a href="{{ route('authors.edit', $author->id) }}">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('authors.destroy', $author->id) }}"
                                style="display: inline;"
                                onsubmit="return confirm('Delete this author?')"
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
        <p>No authors found. Please add your first author.</p>
    @endif

    <br>

    <a href="{{ Auth::user()->role === 'admin'
        ? route('admin.dashboard')
        : route('librarian.dashboard') }}">
        Back to Dashboard
    </a>
@endsection
