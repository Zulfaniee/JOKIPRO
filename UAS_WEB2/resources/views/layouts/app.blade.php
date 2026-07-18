<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ML Joki') — ML Joki Pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #f5c518;
            --gold-dark: #d4a017;
            --bg: #0a0a0f;
            --bg2: #12121a;
            --bg3: #1a1a26;
            --border: rgba(245,197,24,0.15);
            --text: #e8e8f0;
            --text-muted: #8888aa;
            --success: #22c55e;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Outfit',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }

        /* NAVBAR */
        .navbar {
            position:sticky; top:0; z-index:100;
            background:rgba(10,10,15,0.85);
            backdrop-filter:blur(20px);
            border-bottom:1px solid var(--border);
            padding:0 2rem;
            display:flex; align-items:center; justify-content:space-between;
            height:64px;
        }
        .navbar-brand {
            font-size:1.4rem; font-weight:800;
            background:linear-gradient(135deg,#f5c518,#ff6b35);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
            text-decoration:none;
        }
        .navbar-nav { display:flex; align-items:center; gap:1rem; }
        .navbar-nav a {
            color:var(--text-muted); text-decoration:none;
            font-size:.9rem; font-weight:500;
            padding:.4rem .8rem; border-radius:8px;
            transition:all .2s;
        }
        .navbar-nav a:hover { color:var(--gold); background:rgba(245,197,24,.08); }
        .navbar-user {
            display:flex; align-items:center; gap:.8rem;
            font-size:.85rem; color:var(--text-muted);
        }
        .role-badge {
            padding:.2rem .6rem; border-radius:20px; font-size:.75rem; font-weight:600;
            text-transform:uppercase; letter-spacing:.05em;
        }
        .role-admin    { background:rgba(239,68,68,.15);  color:#ef4444; border:1px solid rgba(239,68,68,.3); }
        .role-joki     { background:rgba(245,197,24,.15); color:#f5c518; border:1px solid rgba(245,197,24,.3); }
        .role-customer { background:rgba(59,130,246,.15); color:#3b82f6; border:1px solid rgba(59,130,246,.3); }

        /* SIDEBAR */
        .layout { display:flex; min-height:calc(100vh - 64px); }
        .sidebar {
            width:240px; flex-shrink:0;
            background:var(--bg2);
            border-right:1px solid var(--border);
            padding:1.5rem 1rem;
        }
        .sidebar-section { margin-bottom:1.5rem; }
        .sidebar-label {
            font-size:.7rem; font-weight:700; text-transform:uppercase;
            letter-spacing:.1em; color:var(--text-muted);
            padding:.5rem .75rem; margin-bottom:.25rem;
        }
        .sidebar a {
            display:flex; align-items:center; gap:.6rem;
            padding:.6rem .75rem; border-radius:8px;
            color:var(--text-muted); text-decoration:none;
            font-size:.9rem; font-weight:500; transition:all .2s;
            margin-bottom:.1rem;
        }
        .sidebar a:hover, .sidebar a.active {
            background:rgba(245,197,24,.1); color:var(--gold);
        }
        .sidebar a .icon { font-size:1rem; width:20px; text-align:center; }

        /* MAIN CONTENT */
        .main-content { flex:1; padding:2rem; overflow-x:hidden; }
        .page-title { font-size:1.6rem; font-weight:700; margin-bottom:.5rem; }
        .page-subtitle { color:var(--text-muted); font-size:.9rem; margin-bottom:2rem; }

        /* CARDS */
        .card {
            background:var(--bg2);
            border:1px solid var(--border);
            border-radius:16px; padding:1.5rem;
            margin-bottom:1.5rem;
        }
        .card-header {
            font-size:1rem; font-weight:600; margin-bottom:1rem;
            padding-bottom:.75rem; border-bottom:1px solid var(--border);
        }

        /* STATS GRID */
        .stats-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:1rem; margin-bottom:2rem; }
        .stat-card {
            background:var(--bg2); border:1px solid var(--border);
            border-radius:16px; padding:1.25rem;
            display:flex; flex-direction:column; gap:.5rem;
        }
        .stat-icon { font-size:1.5rem; }
        .stat-value { font-size:1.8rem; font-weight:800; }
        .stat-label { font-size:.8rem; color:var(--text-muted); font-weight:500; }

        /* TABLES */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:.88rem; }
        th {
            text-align:left; padding:.75rem 1rem;
            font-size:.75rem; font-weight:700; text-transform:uppercase;
            letter-spacing:.05em; color:var(--text-muted);
            border-bottom:1px solid var(--border);
        }
        td { padding:.75rem 1rem; border-bottom:1px solid rgba(245,197,24,.05); }
        tr:hover td { background:rgba(245,197,24,.03); }

        /* STATUS BADGES */
        .badge {
            display:inline-flex; align-items:center; gap:.3rem;
            padding:.2rem .65rem; border-radius:20px;
            font-size:.75rem; font-weight:600;
        }
        .badge-pending   { background:rgba(245,158,11,.15);  color:#f59e0b; }
        .badge-paid      { background:rgba(59,130,246,.15);  color:#3b82f6; }
        .badge-progress  { background:rgba(245,197,24,.15);  color:#f5c518; }
        .badge-completed { background:rgba(34,197,94,.15);   color:#22c55e; }
        .badge-cancelled { background:rgba(107,114,128,.15); color:#6b7280; }
        .badge-confirmed { background:rgba(34,197,94,.15);   color:#22c55e; }
        .badge-rejected  { background:rgba(239,68,68,.15);   color:#ef4444; }

        /* BUTTONS */
        .btn {
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.55rem 1.2rem; border-radius:10px;
            font-family:'Outfit',sans-serif; font-size:.88rem; font-weight:600;
            border:none; cursor:pointer; text-decoration:none; transition:all .2s;
        }
        .btn-gold    { background:linear-gradient(135deg,#f5c518,#d4a017); color:#0a0a0f; }
        .btn-gold:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(245,197,24,.3); }
        .btn-outline { background:transparent; color:var(--text-muted); border:1px solid var(--border); }
        .btn-outline:hover { border-color:var(--gold); color:var(--gold); }
        .btn-danger  { background:rgba(239,68,68,.15); color:#ef4444; border:1px solid rgba(239,68,68,.3); }
        .btn-danger:hover { background:rgba(239,68,68,.25); }
        .btn-success { background:rgba(34,197,94,.15); color:#22c55e; border:1px solid rgba(34,197,94,.3); }
        .btn-success:hover { background:rgba(34,197,94,.25); }
        .btn-sm { padding:.35rem .8rem; font-size:.8rem; border-radius:8px; }

        /* FORMS */
        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; font-size:.85rem; font-weight:600; margin-bottom:.4rem; color:var(--text); }
        .form-control {
            width:100%; padding:.65rem 1rem;
            background:var(--bg3); border:1px solid var(--border);
            border-radius:10px; color:var(--text);
            font-family:'Outfit',sans-serif; font-size:.9rem;
            transition:border-color .2s;
        }
        .form-control:focus { outline:none; border-color:var(--gold); }
        .form-control::placeholder { color:var(--text-muted); }
        .form-error { color:#ef4444; font-size:.8rem; margin-top:.3rem; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }

        /* ALERTS */
        .alert {
            padding:.9rem 1.2rem; border-radius:12px;
            font-size:.88rem; font-weight:500; margin-bottom:1.5rem;
            display:flex; align-items:center; gap:.6rem;
        }
        .alert-success { background:rgba(34,197,94,.1);  border:1px solid rgba(34,197,94,.3);  color:#22c55e; }
        .alert-error   { background:rgba(239,68,68,.1);  border:1px solid rgba(239,68,68,.3);  color:#ef4444; }
        .alert-info    { background:rgba(59,130,246,.1); border:1px solid rgba(59,130,246,.3); color:#3b82f6; }

        /* PAGINATION */
        .pagination { display:flex; gap:.4rem; justify-content:center; margin-top:1.5rem; }
        .pagination a, .pagination span {
            padding:.4rem .8rem; border-radius:8px; font-size:.85rem;
            text-decoration:none; color:var(--text-muted);
            border:1px solid var(--border);
        }
        .pagination .active span { background:var(--gold); color:#0a0a0f; border-color:var(--gold); font-weight:700; }
        .pagination a:hover { border-color:var(--gold); color:var(--gold); }

        /* MOBILE */
        @media(max-width:768px) {
            .sidebar { display:none; }
            .main-content { padding:1rem; }
            .form-row { grid-template-columns:1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">⚔️ ML Joki Pro</a>
        <div class="navbar-nav">
            <a href="{{ route('home') }}">🏠 Home</a>
        </div>
        <div class="navbar-user">
            <span class="role-badge role-{{ auth()->user()->role }}">{{ auth()->user()->role }}</span>
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm" style="cursor:pointer">Keluar</button>
            </form>
        </div>
    </nav>

    <div class="layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            @if(auth()->user()->isAdmin())
            <div class="sidebar-section">
                <div class="sidebar-label">Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span> Dashboard
                </a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <span class="icon">📋</span> Kelola Order
                </a>
                <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <span class="icon">💳</span> Pembayaran
                </a>
                <a href="{{ route('admin.payouts.index') }}" class="{{ request()->routeIs('admin.payouts.*') ? 'active' : '' }}">
                    <span class="icon">💸</span> Payout Joki
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span class="icon">👥</span> Kelola User
                </a>
            </div>
            @elseif(auth()->user()->isJoki())
            <div class="sidebar-section">
                <div class="sidebar-label">Joki</div>
                <a href="{{ route('joki.dashboard') }}" class="{{ request()->routeIs('joki.dashboard') ? 'active' : '' }}">
                    <span class="icon">🏠</span> Dashboard
                </a>
                <a href="{{ route('joki.orders') }}" class="{{ request()->routeIs('joki.orders') ? 'active' : '' }}">
                    <span class="icon">⚔️</span> Order Saya
                </a>
            </div>
            @else
            <div class="sidebar-section">
                <div class="sidebar-label">Customer</div>
                <a href="{{ route('customer.orders.index') }}" class="{{ request()->routeIs('customer.orders.index') ? 'active' : '' }}">
                    <span class="icon">🏠</span> Dashboard
                </a>
                <a href="{{ route('customer.orders.create') }}" class="{{ request()->routeIs('customer.orders.create') ? 'active' : '' }}">
                    <span class="icon">➕</span> Order Baru
                </a>
            </div>
            @endif
        </aside>

        <!-- MAIN -->
        <main class="main-content">
            @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
