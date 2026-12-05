@extends('layouts.app')

@section('title', 'Admin Return Reviews')

@section('content')
<h1>Admin - Member Reactivation Reviews</h1>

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
                <th>Book Condition</th>
                <th>Member Explanation</th>
                <th>Submitted Date</th>
                <th>Decision</th>
                <th>Admin Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>
                        {{ $review->member->name }}
                        ({{ $review->member->member_code }})
                    </td>

                    <td>
                        {{ $review->borrowingItem->bookCopy->book->title }}
                    </td>

                    <td>
                        {{ $review->borrowingItem->bookCopy->barcode }}
                    </td>

                    <td>
                        {{ ucfirst($review->book_condition) }}
                    </td>

                    <td>
                        {{ $review->member_explanation ?? 'No explanation provided' }}
                    </td>

                    <td>
                        {{ $review->submitted_at->format('d M Y H:i') }}
                    </td>

                    <td>
                        {{ ucfirst($review->admin_decision) }}
                    </td>

                    <td>
                        @if($review->admin_decision === 'pending')

                            <form
                                action="{{ route('admin.return-reviews.approve', $review) }}"
                                method="POST"
                            >
                                @csrf

                                <label>Admin Note:</label>

                                <textarea
                                    name="admin_note"
                                    rows="2"
                                    placeholder="Optional approval note"
                                ></textarea>

                                <br>

                                <button
                                    type="submit"
                                    onclick="return confirm('Approve this member reactivation? The member will become active with grade F.')"
                                >
                                    Approve
                                </button>
                            </form>

                            <hr>

                            <form
                                action="{{ route('admin.return-reviews.reject', $review) }}"
                                method="POST"
                            >
                                @csrf

                                <label>Rejection Reason:</label>

                                <textarea
                                    name="admin_note"
                                    rows="2"
                                    required
                                    placeholder="Explain why this request is rejected"
                                ></textarea>

                                <br>

                                <button
                                    type="submit"
                                    onclick="return confirm('Reject this reactivation request?')"
                                >
                                    Reject
                                </button>
                            </form>

                        @else

                            Reviewed by:
                            {{ $review->reviewer->name ?? 'Unknown' }}

                            <br>

                            Admin Note:
                            {{ $review->admin_note ?? 'No note' }}

                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8">
                        No return reviews found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="{{ url('/admin/dashboard') }}">
        Back to Admin Dashboard
    </a>
@endsection
