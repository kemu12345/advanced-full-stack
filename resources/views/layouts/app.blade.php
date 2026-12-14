<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        :root { --primary:#315c88; --surface:#fff; --background:#f4f7fb; --text:#1f2937; --muted:#64748b; --danger:#b42318; }
        * { box-sizing:border-box; } body { margin:0; font-family:system-ui,-apple-system,sans-serif; color:var(--text); background:var(--background); }
        .nav { background:var(--primary); color:white; padding:.8rem 1.25rem; } .nav-inner,.container { max-width:1100px; margin:auto; }
        .nav-inner { display:flex; gap:.75rem; align-items:center; flex-wrap:wrap; } .brand { font-weight:750; margin-right:auto; }
        .nav a { color:white; text-decoration:none; padding:.45rem .7rem; border-radius:.4rem; } .nav a:hover { background:#ffffff20; }
        .nav-user { font-size:.9rem; opacity:.92; } .nav-btn { background:#ffffff20; color:white; border:0; border-radius:.4rem; padding:.45rem .7rem; cursor:pointer; font:inherit; } .nav-btn:hover { background:#ffffff35; }
        .container { padding:1.5rem 1rem 3rem; } .header { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
        .card { background:var(--surface); border-radius:.75rem; box-shadow:0 4px 18px #1f293718; overflow:hidden; }
        .table-wrap { overflow-x:auto; } table { border-collapse:collapse; width:100%; } th,td { padding:.8rem; border-bottom:1px solid #e5e7eb; text-align:left; } th { background:#edf3f9; }
        .btn { display:inline-block; border:0; border-radius:.45rem; padding:.55rem .8rem; background:var(--primary); color:white; text-decoration:none; cursor:pointer; font-weight:650; font-size:.95rem; }
        .btn:disabled { opacity:.5; cursor:not-allowed; }
        .btn-secondary { background:#e8eef5; color:var(--text); } .btn-danger { background:var(--danger); }
        .actions { display:flex; gap:.45rem; align-items:center; flex-wrap:wrap; } form.inline { display:inline; }
        .alert { background:#ecfdf3; color:#166534; border:1px solid #bbf7d0; padding:.75rem 1rem; border-radius:.45rem; margin-bottom:1rem; }
        .errors { background:#fff1f0; color:#b42318; border:1px solid #fecaca; padding:.75rem 1rem; border-radius:.45rem; margin-bottom:1rem; }
        .form-card { max-width:720px; margin:auto; background:white; padding:1.25rem; border-radius:.75rem; box-shadow:0 4px 18px #1f293718; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; } .field { margin-bottom:1rem; } label { display:block; font-weight:650; margin-bottom:.35rem; }
        input,textarea,select { width:100%; padding:.65rem; border:1px solid #cbd5e1; border-radius:.45rem; font:inherit; font-size:max(1rem,1em); } textarea { min-height:110px; resize:vertical; }
        input:focus-visible,textarea:focus-visible,select:focus-visible,button:focus-visible,a:focus-visible { outline:2px solid var(--primary); outline-offset:2px; }
        .check { display:flex; align-items:center; gap:.5rem; } .check input { width:auto; } .muted { color:var(--muted); } .details { display:grid; grid-template-columns:180px 1fr; gap:.65rem 1rem; }
        .pagination-bar { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-top:1rem; flex-wrap:wrap; }
        @media (max-width:640px) { .header { align-items:flex-start; flex-direction:column; } .grid,.details { grid-template-columns:1fr; } th,td { padding:.65rem; } }
    </style>
</head>
<body>
<nav class="nav" aria-label="Primary">
    <div class="nav-inner">
        <span class="brand">Training Institute</span>
        @auth
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>
            <span class="nav-user">{{ auth()->user()->name }}{{ auth()->user()->is_admin ? ' (Admin)' : '' }}</span>
            <form class="inline" action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-btn" type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Sign In</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>
<main class="container">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
