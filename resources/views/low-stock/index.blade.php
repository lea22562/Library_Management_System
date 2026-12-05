
@extends('layouts.app')

@section('title', 'Low Stock Books')

@section('content')

<h1>Low Stock Books Report</h1>

<p>Books with two or fewer available physical copies.</p>

@if($books->isEmpty())

    <div class="card">
        <p>No low-stock books found.</p>
    </div>

@else

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Book Title</th>
                <th>Available Copies</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->available_copies }}</td>
                    <td>
                        @if($book->available_copies == 0)
                            <span style="color:red;">Out of Stock</span>
                        @else
                            <span style="color:orange;">Low Stock</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endif

@endsection
