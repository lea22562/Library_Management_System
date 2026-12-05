
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<h1>Admin Dashboard</h1>

<div class="card">
    <h5>Low Stock Books</h5>
    <h2>{{ $stats['low_stock_books'] ?? 0 }}</h2>
    <p>Books with two or fewer available physical copies.</p>
</div>

<p>Welcome, {{ Auth::user()->name }}!</p>
<p>Manage and monitor the entire library system.</p>

<h2>Library Overview</h2>

<div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:15px;">

    @foreach([
        'Total Books' => 'total_books',
        'Physical Copies' => 'total_copies',
        'Available Copies' => 'available_copies',
        'Borrowed Copies' => 'borrowed_copies',
        'Total Members' => 'total_members',
        'Active Members' => 'active_members',
        'Blacklisted Members' => 'blacklisted_members',
        'Overdue Books' => 'overdue_books',
        'Lost Copies' => 'lost_copies',
        'Damaged Copies' => 'damaged_copies',
    ] as $label => $key)

        <div class="card">
            <h5>{{ $label }}</h5>
            <h2>{{ $stats[$key] ?? 0 }}</h2>
        </div>

    @endforeach

</div>

<h2>Administration</h2>

<div class="card">
    <p><a href="{{ route('books.index') }}">Manage Books →</a></p>
    <p><a href="{{ route('categories.index') }}">Manage Categories →</a></p>
    <p><a href="{{ route('authors.index') }}">Manage Authors →</a></p>
    <p><a href="{{ route('publishers.index') }}">Manage Publishers →</a></p>
    <p><a href="{{ route('book-copies.index') }}">Manage Physical Copies →</a></p>
    <p><a href="{{ route('members.index') }}">Manage Members →</a></p>
    <p><a href="{{ route('borrowings.index') }}">Manage Borrowings →</a></p>
    <p><a href="{{ route('returns.index') }}">Manage Returns →</a></p>
    <p><a href="{{ route('admin.return-reviews.index') }}">Review Member Reactivation Requests →</a></p>
    <p><a href="{{ route('admin.inventory-transactions.index') }}">Inventory Transaction History →</a></p>
</div>

@endsection
