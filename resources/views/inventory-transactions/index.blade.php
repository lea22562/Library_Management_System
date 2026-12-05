@extends('layouts.app')

@section('title', 'Inventory Transaction History')

@section('content')
<h1>Inventory Transaction History</h1>

    <form action="{{ route(auth()->user()->role . '.inventory-transactions.index') }}" method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search book title or barcode"
            value="{{ request('search') }}"
        >

        <select name="type">
            <option value="">All Transaction Types</option>
            <option value="acquired" {{ request('type') == 'acquired' ? 'selected' : '' }}>Acquired</option>
            <option value="borrowed" {{ request('type') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
            <option value="returned" {{ request('type') == 'returned' ? 'selected' : '' }}>Returned</option>
            <option value="lost" {{ request('type') == 'lost' ? 'selected' : '' }}>Lost</option>
            <option value="damaged" {{ request('type') == 'damaged' ? 'selected' : '' }}>Damaged</option>
        </select>

        <input
            type="date"
            name="date"
            value="{{ request('date') }}"
        >

        <button type="submit">Filter</button>

        <a href="{{ route(auth()->user()->role . '.inventory-transactions.index') }}">Clear</a>
    </form>


    <p>View all physical book inventory activities.</p>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($transactions->isEmpty())

        <div class="empty">
            No inventory transactions found.
        </div>

    @else

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Book Title</th>
                    <th>Barcode</th>
                    <th>Transaction Type</th>
                    <th>Description</th>
                    <th>Performed By</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->id }}</td>

                        <td>
                            {{ $transaction->bookCopy->book->title ?? 'Unknown' }}
                        </td>

                        <td>
                            {{ $transaction->bookCopy->barcode ?? 'Unknown' }}
                        </td>

                        <td>
                            {{ ucfirst($transaction->transaction_type) }}
                        </td>

                        <td>
                            {{ $transaction->description ?? '-' }}
                        </td>

                        <td>
                            {{ $transaction->user->name ?? 'Unknown' }}
                        </td>

                        <td>
                            {{ $transaction->transaction_date->format('d M Y H:i') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
                <div style="margin-top: 20px;">
                    {{ $transactions->links() }}
                </div>

    @endif
@endsection
