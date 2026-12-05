<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library Management System')</title>
    <style>
        :root{--navy:#14243a;--blue:#2563eb;--blue2:#1d4ed8;--ink:#1e293b;--muted:#64748b;--line:#e2e8f0;--bg:#f4f7fb;--white:#fff;--green:#15803d;--red:#b91c1c;--amber:#b45309}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:14px/1.55 Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
        a{color:var(--blue);text-decoration:none;font-weight:600}a:hover{color:var(--blue2);text-decoration:underline}
        .shell{min-height:100vh;display:flex}.sidebar{width:250px;background:var(--navy);color:#dbeafe;padding:24px 16px;flex-shrink:0}
        .brand{font-size:19px;font-weight:800;color:#fff;line-height:1.25;margin:2px 10px 7px}.brand-sub{font-size:11px;color:#94a3b8;margin:0 10px 26px;letter-spacing:1.4px;text-transform:uppercase}
        .nav-label{font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:1.4px;margin:20px 10px 8px}
        .sidebar nav a{display:flex;align-items:center;padding:10px 12px;margin:3px 0;border-radius:9px;color:#dbeafe;font-weight:500}
        .sidebar nav a:hover,.sidebar nav a.active{background:#263b57;color:#fff;text-decoration:none}
        .main{min-width:0;flex:1}.topbar{height:68px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 30px}
        .topbar strong{font-size:14px}.user-meta{color:var(--muted);font-size:13px}.content{padding:28px 30px;max-width:1500px;margin:0 auto}
        h1{font-size:26px;line-height:1.25;margin:0 0 20px;color:#172554}h2{font-size:19px;margin:24px 0 12px}h3{font-size:16px;margin:20px 0 10px}
        p{margin:10px 0}form{margin:8px 0}label{display:inline-block;font-weight:650;margin:8px 0 5px}
        input:not([type=checkbox]):not([type=radio]),select,textarea{width:100%;max-width:520px;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:var(--ink);font:inherit;display:block}
        input:focus,select:focus,textarea:focus{outline:3px solid #bfdbfe;border-color:var(--blue)}
        input[type=checkbox],input[type=radio]{width:auto}button,.btn{border:0;border-radius:8px;padding:9px 14px;background:var(--blue);color:#fff;font:600 13px inherit;cursor:pointer;display:inline-block;margin:3px 2px}
        button:hover,.btn:hover{background:var(--blue2);color:#fff;text-decoration:none}button[type=submit]{vertical-align:middle}
        table{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:12px;overflow:hidden;margin:16px 0;box-shadow:0 2px 8px #0f172a08}
        th{background:#eff4fb;color:#334155;text-align:left;font-size:12px;text-transform:uppercase;letter-spacing:.45px}
        th,td{padding:12px 14px;border-bottom:1px solid var(--line);vertical-align:top}tr:last-child td{border-bottom:0}tbody tr:hover{background:#f8fafc}
        .card,.panel{background:#fff;border:1px solid var(--line);border-radius:13px;padding:18px;box-shadow:0 2px 8px #0f172a08}
        .content>div[style*="grid"]{grid-template-columns:repeat(auto-fit,minmax(180px,1fr))!important}
        .content>div[style*="grid"] .card{border-top:3px solid var(--blue);padding:18px}
        .content>div[style*="grid"] h5{color:var(--muted);font-size:12px;margin:0 0 7px}.content>div[style*="grid"] h2{font-size:27px;margin:0;color:#172554}
        [style*="color: green"],[style*="color:green"]{color:var(--green)!important}[style*="color: red"],[style*="color:red"]{color:var(--red)!important}
        ul{padding-left:22px}.alert{padding:12px 15px;border-radius:9px;margin:12px 0}.footer{padding:18px 30px;color:#94a3b8;font-size:12px}
        .logout{background:transparent;color:#475569;border:1px solid var(--line)}.logout:hover{background:#f1f5f9;color:#0f172a}
        @media(max-width:850px){.shell{display:block}.sidebar{width:100%;padding:15px}.brand-sub{margin-bottom:10px}.sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.sidebar nav a{padding:7px 9px}.nav-label{width:100%;margin:8px 8px 0}.topbar{padding:0 18px}.content{padding:20px 15px}table{display:block;overflow-x:auto;white-space:nowrap}}
    </style>
</head>
<body>
@if(\Illuminate\Support\Facades\Auth::check())
<div class="shell">
    <aside class="sidebar">
        <div class="brand">Library Management</div>
        <div class="brand-sub">Management Portal</div>
        <nav>
            <div class="nav-label">Overview</div>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
            @else
                <a href="{{ route('librarian.dashboard') }}">▦ &nbsp; Dashboard</a>
            @endif
            <div class="nav-label">Catalog</div>
            <a href="{{ route('books.index') }}">▤ &nbsp; Books</a>
            <a href="{{ route('book-copies.index') }}">▣ &nbsp; Physical Copies</a>
            <a href="{{ route('categories.index') }}">▦ &nbsp; Categories</a>
            <a href="{{ route('authors.index') }}">✎ &nbsp; Authors</a>
            <a href="{{ route('publishers.index') }}">▧ &nbsp; Publishers</a>
            <div class="nav-label">Circulation</div>
            <a href="{{ route('members.index') }}">♙ &nbsp; Members</a>
            <a href="{{ route('borrowings.index') }}">⇄ &nbsp; Borrowings</a>
            <a href="{{ route('returns.index') }}">↩ &nbsp; Returns</a>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.inventory-transactions.index') }}">▤ &nbsp; Inventory History</a>
                <a href="{{ route('admin.return-reviews.index') }}">✓ &nbsp; Return Reviews</a>
            @else
                <a href="{{ route('librarian.inventory-transactions.index') }}">▤ &nbsp; Inventory History</a>
            @endif
        </nav>
    </aside>
    <main class="main">
        <header class="topbar">
            <strong>@yield('title', 'Library Management System')</strong>
            <div><span class="user-meta">{{ Auth::user()->name }} · {{ ucfirst(Auth::user()->role) }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline-block;margin-left:12px">
                    @csrf <button class="logout" type="submit">Log out</button>
                </form>
            </div>
        </header>
        <section class="content">
            @if(session('success'))<div class="alert" style="background:#dcfce7;color:#166534">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert" style="background:#fee2e2;color:#991b1b">{{ session('error') }}</div>@endif
            @yield('content')
        </section>
        <div class="footer">Library Management System · Staff Portal</div>
    </main>
</div>
@else
    <main class="content" style="max-width:560px;padding-top:7vh">
        @yield('content')
    </main>
@endif
</body>
</html>
