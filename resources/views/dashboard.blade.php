<!DOCTYPE html>
<html>
<head>
    <title>Library Dashboard</title>
</head>
<body>

    <h1>Welcome to the Library Management System</h1>

    <p>You are logged in as: {{ Auth::user()->name }}</p>

    <p>Your role: {{ Auth::user()->role }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>