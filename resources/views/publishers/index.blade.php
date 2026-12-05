@extends('layouts.app')

@section('title', 'Publisher Management')

@section('content')
<h1>Publisher Management</h1>

    <p>Welcome, {{ Auth::user()->name }}</p>

    <a href="{{ route('publishers.create') }}">+ Add New Publisher</a>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($publishers->count() > 0)

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Publisher Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($publishers as $publisher)
                    <tr>
                        <td>{{ $publisher->id }}</td>
                        <td>{{ $publisher->name }}</td>
                        <td>{{ $publisher->address ?? 'No address' }}</td>
                        <td>{{ $publisher->phone ?? 'No phone' }}</td>

                        <td>
                            <a href="{{ route('publishers.edit', $publisher->id) }}">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('publishers.destroy', $publisher->id) }}"
                                style="display:inline;"
                                onsubmit="return confirm('Delete this publisher?')"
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
        <p>No publishers found. Please add your first publisher.</p>
    @endif

    <br>

    <a href="{{ Auth::user()->role === 'admin'
        ? route('admin.dashboard')
        : route('librarian.dashboard') }}">
        Back to Dashboard
    </a>
@endsection
