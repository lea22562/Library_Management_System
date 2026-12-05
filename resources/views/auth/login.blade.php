
@extends('layouts.app')

@section('title', 'Staff Login')

@section('content')

<div style="max-width:420px; margin:30px auto;">

    <div class="card" style="padding:32px;">

        <div style="text-align:center; margin-bottom:25px;">
            <div style="font-size:42px;">📚</div>
            <h1 style="font-size:25px; margin-bottom:5px;">
                Library Management
            </h1>
            <p style="color:#64748b;">
                Staff Portal Login
            </p>
        </div>

        @if($errors->any())
            <div class="alert" style="background:#fee2e2;color:#991b1b;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autofocus
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" style="width:100%; margin-top:22px;">
                Sign In
            </button>
        </form>

        <p style="text-align:center; color:#64748b; font-size:12px; margin-top:25px;">
            Authorized Admin and Librarian Access Only
        </p>

    </div>

</div>

@endsection
