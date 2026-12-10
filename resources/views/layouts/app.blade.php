<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RIC Lost & Found')</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:#f4f6fa;color:#1d2433}
        a{text-decoration:none;color:inherit}
        .nav{background:#fff;border-bottom:1px solid #e3e7ee;padding:12px 32px;display:flex;justify-content:space-between;align-items:center}
        .brand{color:#0d6efd;font-weight:700}
        .nav-links{display:flex;gap:14px;align-items:center;font-size:14px}
        .container{max-width:1000px;margin:0 auto;padding:28px 20px}
        .card{background:#fff;border:1px solid #e3e7ee;border-radius:10px;padding:18px}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:16px}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
        .stat small{color:#667085;display:block}.stat strong{font-size:30px;color:#0d6efd}
        .btn{display:inline-block;padding:8px 16px;border-radius:6px;border:1px solid #0d6efd;background:#0d6efd;color:#fff;font-size:14px;cursor:pointer;font-family:inherit}
        .btn-outline{background:#fff;color:#0d6efd}
        .btn-green{background:#198754;border-color:#198754}
        .btn-red{background:#fff;color:#dc3545;border-color:#dc3545}
        .btn-sm{padding:4px 10px;font-size:12px}
        .btn-block{width:100%}
        .hero{background:linear-gradient(135deg,#0d6efd,#0a58ca);color:#fff;padding:40px 0}
        .hero form{display:flex;gap:10px;max-width:640px;margin:14px 0}
        .hero input{flex:1}
        label{display:block;font-size:13px;font-weight:600;margin:12px 0 4px}
        input,select,textarea{width:100%;padding:9px 11px;border:1px solid #cfd6e2;border-radius:6px;font-size:14px;font-family:inherit;background:#fff}
        .form-box{max-width:420px;margin:30px auto}
        .row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .radio{display:flex;gap:18px}.radio label{font-weight:400;display:flex;gap:6px;align-items:center}.radio input{width:auto}
        .badge{display:inline-block;padding:2px 9px;border-radius:99px;font-size:11px;font-weight:600}
        .lost{background:#fde2e4;color:#b42318}.found{background:#d9f5e5;color:#157347}
        .open{background:#fff3cd;color:#8a6100}.resolved{background:#e4e7ec;color:#475467}
        .item-top{display:flex;justify-content:space-between;margin-bottom:8px}
        .item small{display:block;color:#667085;font-size:12px}
        table{width:100%;border-collapse:collapse;font-size:14px}
        th{text-align:left;color:#667085;font-size:12px;padding:8px;border-bottom:2px solid #e3e7ee}
        td{padding:10px 8px;border-bottom:1px solid #eef0f4}
        .detail th{width:160px;border:0;border-bottom:1px solid #eef0f4;font-size:13px}
        .actions{display:flex;gap:6px;flex-wrap:wrap}.actions form{margin:0}
        .search-bar{display:flex;gap:10px;margin-bottom:18px}
        .alert{padding:10px 14px;border-radius:6px;margin-bottom:16px;font-size:14px}
        .alert-ok{background:#d9f5e5;color:#157347}.alert-err{background:#fde2e4;color:#b42318}
        .logout{background:none;border:1px solid #0d6efd;color:#0d6efd;border-radius:6px;padding:4px 12px;cursor:pointer;font-size:13px}
        h1,h2{margin-top:0}
        @media(max-width:700px){.grid-3,.row{grid-template-columns:1fr}.nav{flex-direction:column;gap:8px}}
    </style>
</head>
<body>
<nav class="nav">
    <a class="brand" href="{{ route('home') }}">RIC Lost &amp; Found</a>
    <div class="nav-links">
        @guest
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('items.index') }}">Browse Items</a>
            <a class="btn btn-outline btn-sm" href="{{ route('login') }}">Login</a>
            <a class="btn btn-sm" href="{{ route('register') }}">Register</a>
        @else
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.items') }}">Manage Items</a>
                <span>Administrator</span>
            @else
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('items.index') }}">Browse Items</a>
                <a href="{{ route('items.create') }}">Report Item</a>
                <a href="{{ route('my-reports') }}">My Reports</a>
                <span>{{ auth()->user()->name }}</span>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button class="logout" type="submit">Logout</button>
            </form>
        @endguest
    </div>
</nav>

@yield('hero')

<main class="container">
    @if (session('success'))
        <div class="alert alert-ok">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-err">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
