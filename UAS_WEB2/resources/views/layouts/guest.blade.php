<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') — ML Joki Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Outfit',sans-serif;
            background:#0a0a0f;
            color:#e8e8f0;
            min-height:100vh;
            display:flex; align-items:center; justify-content:center;
            position:relative; overflow:hidden;
        }
        body::before {
            content:'';
            position:fixed; inset:0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(245,197,24,.08) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 80%, rgba(255,107,53,.06) 0%, transparent 60%);
        }
        .auth-container {
            position:relative; z-index:1;
            width:100%; max-width:440px; padding:1rem;
        }
        .auth-logo {
            text-align:center; margin-bottom:2rem;
        }
        .auth-logo a {
            font-size:2rem; font-weight:900; text-decoration:none;
            background:linear-gradient(135deg,#f5c518,#ff6b35);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
        }
        .auth-logo p { color:#8888aa; font-size:.9rem; margin-top:.3rem; }

        .auth-card {
            background:rgba(18,18,26,.9);
            border:1px solid rgba(245,197,24,.15);
            border-radius:20px; padding:2rem;
            backdrop-filter:blur(20px);
            box-shadow:0 25px 50px rgba(0,0,0,.5);
        }
        .auth-card h2 { font-size:1.5rem; font-weight:700; margin-bottom:.4rem; }
        .auth-card p.sub { color:#8888aa; font-size:.88rem; margin-bottom:1.8rem; }

        .form-group { margin-bottom:1.1rem; }
        .form-label { display:block; font-size:.85rem; font-weight:600; margin-bottom:.4rem; }
        .form-control {
            width:100%; padding:.7rem 1rem;
            background:rgba(26,26,38,.8); border:1px solid rgba(245,197,24,.15);
            border-radius:10px; color:#e8e8f0;
            font-family:'Outfit',sans-serif; font-size:.9rem; transition:border-color .2s;
        }
        .form-control:focus { outline:none; border-color:#f5c518; }
        .form-control::placeholder { color:#555566; }
        .form-error { color:#ef4444; font-size:.78rem; margin-top:.3rem; }

        .btn-submit {
            width:100%; padding:.8rem;
            background:linear-gradient(135deg,#f5c518,#d4a017);
            color:#0a0a0f; font-family:'Outfit',sans-serif;
            font-size:1rem; font-weight:700; border:none;
            border-radius:12px; cursor:pointer; transition:all .2s;
            margin-top:.5rem;
        }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(245,197,24,.35); }

        .auth-footer { text-align:center; margin-top:1.5rem; font-size:.85rem; color:#8888aa; }
        .auth-footer a { color:#f5c518; text-decoration:none; font-weight:600; }
        .auth-footer a:hover { text-decoration:underline; }

        .alert {
            padding:.8rem 1rem; border-radius:10px; margin-bottom:1rem;
            font-size:.85rem; font-weight:500;
        }
        .alert-error { background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.3); color:#ef4444; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-logo">
            <a href="{{ route('home') }}">⚔️ ML Joki Pro</a>
            <p>Layanan Joki Mobile Legends #1</p>
        </div>
        <div class="auth-card">
            @yield('content')
        </div>
        <div class="auth-footer">
            @yield('footer')
        </div>
    </div>
</body>
</html>
