<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Management System') | RP Tumba College</title>
    <style>
        :root { --navy:#10243a; --blue:#2457c5; --blue-dark:#19449f; --ink:#172638; --muted:#64748b; --line:#e5eaf1; --surface:#f4f7fb; --white:#fff; --green:#16794b; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--surface); color:var(--ink); font-family:Inter,Segoe UI,Arial,sans-serif; line-height:1.55; }
        a { color:inherit; text-decoration:none; }
        .topbar { background:var(--navy); color:white; }
        .topbar-inner { max-width:1120px; margin:auto; padding:17px 24px; display:flex; align-items:center; justify-content:space-between; gap:20px; }
        .brand { display:flex; align-items:center; gap:12px; font-weight:750; letter-spacing:.01em; }
        .brand-mark { width:39px; height:39px; border-radius:11px; display:grid; place-items:center; background:#2d65d5; font-weight:800; }
        .brand small { display:block; color:#b8c8df; font-size:11px; font-weight:500; letter-spacing:.08em; text-transform:uppercase; }
        .nav { display:flex; gap:10px; align-items:center; }
        .nav a { padding:9px 13px; border-radius:8px; color:#dce7f6; font-size:14px; font-weight:600; }
        .nav a:hover,.nav a.active { background:#ffffff18; color:white; }
        main { max-width:1120px; margin:38px auto; padding:0 24px 50px; }
        .eyebrow { color:var(--blue); text-transform:uppercase; font-size:11px; letter-spacing:.13em; font-weight:800; }
        h1 { margin:7px 0 5px; font-size:clamp(26px,4vw,34px); line-height:1.2; letter-spacing:-.035em; color:var(--navy); }
        .subtitle { color:var(--muted); margin:0; }
        .page-head { display:flex; justify-content:space-between; align-items:flex-end; gap:20px; margin-bottom:25px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; border:0; border-radius:9px; padding:11px 17px; background:var(--blue); color:white; font-weight:700; font-size:14px; cursor:pointer; transition:.15s; }
        .btn:hover { background:var(--blue-dark); transform:translateY(-1px); }
        .btn.secondary { background:white; color:var(--navy); border:1px solid var(--line); }
        .card { background:white; border:1px solid var(--line); border-radius:15px; box-shadow:0 8px 25px #18304d08; }
        .alert { border-radius:10px; padding:13px 16px; margin:0 0 18px; font-size:14px; }
        .alert.success { background:#eaf8f0; color:#12633d; border:1px solid #c8ecd7; }
        .alert.error { background:#fff1f0; color:#a52b26; border:1px solid #ffd8d5; }
        .alert ul { margin:5px 0 0; padding-left:20px; }
        .footer { text-align:center; color:#8793a3; font-size:12px; padding:20px 12px 30px; }
        @media(max-width:640px) { .topbar-inner { padding:14px 16px; flex-wrap:wrap; } .nav { width:100%; } main { margin:27px auto; padding:0 16px 35px; } .page-head { align-items:flex-start; flex-direction:column; } .page-head .btn { width:100%; } }
    </style>
    @stack('styles')
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ route('students.index') }}">
            <span class="brand-mark">RP</span>
            <span>RP TUMBA COLLEGE<small>Student Management System</small></span>
        </a>
        <nav class="nav" aria-label="Main navigation">
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}">Students</a>
            <a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">Register student</a>
        </nav>
    </div>
</header>
<main>
    @if (session('success'))
        <div class="alert success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert error" role="alert">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
<footer class="footer">RP Tumba College · Department of Information Communication Technology · {{ date('Y') }}</footer>
</body>
</html>
