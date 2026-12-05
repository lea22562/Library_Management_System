@extends('layouts.app')

@section('title', 'Book Returns')

@section('content')
<h1>Book Return Management</h1>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Member</th>
                <th>Book</th>
                <th>Barcode</th>
                <th>Borrowed Date</th>
                <th>Due Date</th>
                <th>Return Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>
                        {{ $item->borrowing->member->name }}
                        ({{ $item->borrowing->member->member_code }})
                    </td>

                    <td>{{ $item->bookCopy->book->title }}</td>

                    <td>{{ $item->bookCopy->barcode }}</td>

                    <td>
                        {{ $item->borrowing->borrowed_at->format('d M Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->due_date)->format('d M Y') }}
                    </td>

                    <td>
                        {{ ucfirst(str_replace('_', ' ', $item->return_status)) }}

                        @if(
                            $item->return_status === 'borrowed' &&
                            \Carbon\Carbon::parse($item->due_date)->lt(today())
                        )
                            <strong style="color:red">(Overdue)</strong>
                        @endif
                    </td>

                    <td>
                        {{-- Normal return --}}
                        @if($item->return_status === 'borrowed')

                            <form
                                action="{{ route('returns.complete', $item) }}"
                                method="POST"
                            >
                                @csrf

                                <label>Book Condition:</label>

                                <select name="condition_on_return" required>
                                    <option value="good">Good</option>
                                    <option value="fair">Fair</option>
                                    <option value="poor">Poor</option>
                                </select>

                                <button
                                    type="submit"
                                    onclick="return confirm('Confirm this book return?')"
                                >
                                    Return Book
                                </button>
                            </form>

                        {{-- Special return after no_return --}}
                        @elseif($item->return_status === 'no_return')

                            <form
                                action="{{ route('returns.complete-no-return', $item) }}"
                                method="POST"
                            >
                                @csrf

                                <label>Book Condition:</label>

                                <select name="condition_on_return" required>
                                    <option value="good">Good</option>
                                    <option value="fair">Fair</option>
                                    <option value="poor">Poor</option>
                                </select>

                                <br><br>

                                <label>Member Explanation:</label>

                                <textarea
                                    name="member_explanation"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Explain why the book was returned late..."
                                ></textarea>

                                <br><br>

                                <button
                                    type="submit"
                                    onclick="return confirm('Record this late recovery and submit it for admin review?')"
                                >
                                    Record Return & Submit Review
                                </button>
                            </form>

                        @elseif($item->return_status === 'returned_after_no_return')

                            Return recorded; admin review pending or awaiting decision.

                        @else

                            No return action

                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7">No borrowed books found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="{{ url('/admin/dashboard') }}">
        Back to Admin Dashboard
    </a>
@endsection
