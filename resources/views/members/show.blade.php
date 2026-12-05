@extends('layouts.app')

@section('title', 'Member Details — {{ $member->member_code }}')

@section('content')
<h1>Member Details</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <h2>{{ $member->name }} ({{ $member->member_code }})</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Status</th>
            <td>
                @if ($member->status === 'active')
                    <span style="color: green;"><strong>Active</strong></span>
                @elseif ($member->status === 'blacklisted')
                    <span style="color: red;"><strong>Blacklisted</strong></span>
                @else
                    <span style="color: gray;"><strong>Inactive</strong></span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Grade</th>
            <td>{{ $member->grade }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $member->phone ?? '-' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $member->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $member->address ?? '-' }}</td>
        </tr>
        <tr>
            <th>Late Return Count</th>
            <td>{{ $member->late_return_count }}</td>
        </tr>
        <tr>
            <th>Joined At</th>
            <td>{{ $member->joined_at?->format('Y-m-d') ?? '-' }}</td>
        </tr>
        @if ($member->status === 'blacklisted')
            <tr>
                <th>Blacklisted At</th>
                <td>{{ $member->blacklisted_at?->format('Y-m-d H:i') ?? '-' }}</td>
            </tr>
            <tr>
                <th>Blacklist Reason</th>
                <td>{{ $member->blacklist_reason ?? '-' }}</td>
            </tr>
        @endif
        @if ($member->reactivated_at)
            <tr>
                <th>Last Reactivated At</th>
                <td>{{ $member->reactivated_at->format('Y-m-d H:i') }}</td>
            </tr>
        @endif
    </table>

    <br>

    <p>
        <a href="{{ route('members.edit', $member) }}">Edit Member</a>
    </p>

    {{-- Status actions --}}
    <h3>Status Actions</h3>

    @if ($member->status !== 'blacklisted')
        <form method="POST" action="{{ route('members.blacklist', $member) }}" style="margin-bottom: 15px;">
            @csrf
            <label>Blacklist Reason: *</label><br>
            <textarea name="blacklist_reason" rows="2" required placeholder="Why is this member being blacklisted?"></textarea>
            <br>
            <button type="submit" onclick="return confirm('Blacklist this member?')">Blacklist Member</button>
        </form>
    @endif

    @if ($member->status === 'blacklisted')
        <form method="POST" action="{{ route('members.reactivate', $member) }}" style="margin-bottom: 15px;">
            @csrf
            <label>Reactivation Reason: *</label><br>
            <textarea name="reason" rows="2" required placeholder="Why is this member being reactivated?"></textarea>
            <br>
            <label>
                <input type="checkbox" name="reset_grade" value="1" checked>
                Reset grade to F
            </label>
            <br>
            <button type="submit" onclick="return confirm('Reactivate this member?')">Reactivate Member</button>
        </form>
    @endif

    @if ($member->status === 'active')
        <form method="POST" action="{{ route('members.set-inactive', $member) }}" style="margin-bottom: 15px;">
            @csrf
            <label>Reason for Inactive: *</label><br>
            <textarea name="reason" rows="2" required placeholder="Why is this member being set inactive?"></textarea>
            <br>
            <button type="submit" onclick="return confirm('Set this member to inactive?')">Set Inactive</button>
        </form>
    @endif

    {{-- Borrowing history --}}
    <h3>Borrowing History</h3>
    @if ($member->borrowings->count() > 0)
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Borrowed At</th>
                    <th>Status</th>
                    <th>Items</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($member->borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowing->id }}</td>
                        <td>{{ $borrowing->borrowed_at?->format('Y-m-d H:i') }}</td>
                        <td>{{ $borrowing->status }}</td>
                        <td>
                            @foreach ($borrowing->items as $item)
                                {{ $item->bookCopy->book->title ?? 'Unknown' }}
                                ({{ $item->return_status }})
                                @if (!$loop->last), @endif
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No borrowings yet.</p>
    @endif

    {{-- Status history --}}
    <h3>Status History</h3>
    @if ($member->statusHistory->count() > 0)
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Reason</th>
                    <th>Changed By</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($member->statusHistory->sortByDesc('created_at') as $history)
                    <tr>
                        <td>{{ $history->created_at?->format('Y-m-d H:i') }}</td>
                        <td>{{ $history->old_status ?? '-' }}</td>
                        <td>{{ $history->new_status }}</td>
                        <td>{{ $history->reason ?? '-' }}</td>
                        <td>{{ $history->changedBy->name ?? 'System' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No status changes recorded.</p>
    @endif

    {{-- Grade history --}}
    <h3>Grade History</h3>
    @if ($member->gradeHistory->count() > 0)
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Reason</th>
                    <th>Changed By</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($member->gradeHistory->sortByDesc('created_at') as $history)
                    <tr>
                        <td>{{ $history->created_at?->format('Y-m-d H:i') }}</td>
                        <td>{{ $history->old_grade ?? '-' }}</td>
                        <td>{{ $history->new_grade }}</td>
                        <td>{{ $history->reason ?? '-' }}</td>
                        <td>{{ $history->changedBy->name ?? 'System' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No grade changes recorded.</p>
    @endif

    <br>
    <a href="{{ route('members.index') }}">Back to Members</a> |
    <a href="{{ Auth::user()->role === 'admin'
        ? route('admin.dashboard')
        : route('librarian.dashboard') }}">
        Back to Dashboard
    </a>
@endsection
