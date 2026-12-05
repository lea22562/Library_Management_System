@extends('layouts.app')

@section('title', 'Members')

@section('content')
<h1>Members</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <p>
        <a href="{{ route('members.create') }}">+ Register New Member</a>
    </p>

    <form method="GET" action="{{ route('members.index') }}" style="margin-bottom: 20px;">
        <input
            type="text"
            name="search"
            placeholder="Search name, code, email, phone"
            value="{{ $search ?? '' }}"
        >

        <select name="status">
            <option value="">All statuses</option>
            <option value="active" @selected(($status ?? '') === 'active')>Active</option>
            <option value="blacklisted" @selected(($status ?? '') === 'blacklisted')>Blacklisted</option>
            <option value="inactive" @selected(($status ?? '    ') === 'inactive')>Inactive</option>
        </select>

        <select name="grade">
            <option value="">All grades</option>
            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $g)
                <option value="{{ $g }}" @selected($grade === $g)>Grade {{ $g }}</option>
            @endforeach
        </select>

        <button type="submit">Filter</button>
        <a href="{{ route('members.index') }}">Reset</a>
    </form>

    @if ($members->count() > 0)
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th>Late Returns</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($members as $member)
                    <tr>
                        <td>{{ $member->member_code }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->phone ?? '-' }}</td>
                        <td>{{ $member->email ?? '-' }}</td>
                        <td>{{ $member->grade }}</td>
                        <td>
                            @if ($member->status === 'active')
                                <span style="color: green;">Active</span>
                            @elseif ($member->status === 'blacklisted')
                                <span style="color: red;">Blacklisted</span>
                            @else
                                <span style="color: gray;">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $member->late_return_count }}</td>
                        <td>{{ $member->joined_at?->format('Y-m-d') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('members.show', $member) }}">View</a>
                            |
                            <a href="{{ route('members.edit', $member) }}">Edit</a>
                            |
                            <form
                                method="POST"
                                action="{{ route('members.destroy', $member) }}"
                                style="display: inline;"
                                onsubmit="return confirm('Delete this member?')"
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
        <p>No members found.</p>
    @endif

    <br>

    <a href="{{ Auth::user()->role === 'admin'
        ? route('admin.dashboard')
        : route('librarian.dashboard') }}">
        Back to Dashboard
    </a>
@endsection
