<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ML Joki Pro — Layanan Joki Mobile Legends Terbaik & Terpercaya</title>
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
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Outfit',sans-serif; background:var(--bg); color:var(--text); line-height:1.6; overflow-x:hidden; }

        /* HERO BACKGROUND EFFECT */
        body::before {
            content:''; position:absolute; top:0; left:0; width:100%; height:100%;
            background: radial-gradient(circle at 50% -20%, rgba(245,197,24,0.15) 0%, transparent 60%);
            z-index:-1;
        }

        /* HEADER & NAV */
        header {
            max-width:1200px; margin:0 auto; padding:1.5rem 2rem;
            display:flex; justify-content:space-between; align-items:center;
        }
        .logo {
            font-size:1.6rem; font-weight:900; text-decoration:none;
            background:linear-gradient(135deg,#f5c518,#ff6b35);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
        }
        .nav-links { display:flex; align-items:center; gap:1.5rem; }
        .nav-links a { color:var(--text); text-decoration:none; font-weight:500; font-size:.95rem; transition:color .2s; }
        .nav-links a:hover { color:var(--gold); }

        /* BUTTONS */
        .btn {
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.7rem 1.5rem; border-radius:10px;
            font-family:'Outfit',sans-serif; font-size:.9rem; font-weight:600;
            border:none; cursor:pointer; text-decoration:none; transition:all .2s;
        }
        .btn-gold { background:linear-gradient(135deg,#f5c518,#d4a017); color:#0a0a0f; }
        .btn-gold:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(245,197,24,.3); }
        .btn-outline { background:transparent; color:var(--text); border:1px solid var(--border); }
        .btn-outline:hover { border-color:var(--gold); color:var(--gold); }

        /* HERO SECTION */
        .hero {
            max-width:1200px; margin:0 auto; padding:5rem 2rem;
            display:grid; grid-template-columns:1.2fr 0.8fr; gap:4rem; align-items:center;
        }
        .hero-text h1 { font-size:3.5rem; font-weight:900; line-height:1.1; margin-bottom:1.5rem; }
        .hero-text h1 span {
            background:linear-gradient(135deg,#f5c518,#ff6b35);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
        }
        .hero-text p { font-size:1.15rem; color:var(--text-muted); margin-bottom:2.5rem; max-width:600px; }
        .hero-actions { display:flex; gap:1rem; }

        .hero-badge {
            background:rgba(245,197,24,0.1); border:1px solid var(--border);
            color:var(--gold); padding:.4rem .8rem; border-radius:20px;
            font-size:.8rem; font-weight:600; text-transform:uppercase;
            letter-spacing:.05em; display:inline-flex; margin-bottom:1rem;
        }

        /* CARD/PANEL */
        .features { max-width:1200px; margin:0 auto; padding:5rem 2rem; }
        .section-title { text-align:center; margin-bottom:3rem; }
        .section-title h2 { font-size:2.2rem; font-weight:800; }
        .section-title p { color:var(--text-muted); font-size:1rem; margin-top:.5rem; }

        .grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:2rem; }
        .f-card {
            background:var(--bg2); border:1px solid var(--border);
            border-radius:20px; padding:2rem; transition:transform .2s;
        }
        .f-card:hover { transform:translateY(-5px); }
        .f-icon { font-size:2.5rem; margin-bottom:1.5rem; }
        .f-card h3 { font-size:1.25rem; font-weight:700; margin-bottom:.5rem; }
        .f-card p { color:var(--text-muted); font-size:.95rem; }

        /* PRICES SECTION */
        .prices { background:var(--bg2); border-y:1px solid var(--border); padding:6rem 2rem; }
        .prices-container { max-width:1200px; margin:0 auto; }
        .prices-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:1.5rem; }
        .price-card {
            background:var(--bg); border:1px solid var(--border);
            border-radius:16px; padding:1.5rem; text-align:center;
            transition:transform .2s;
        }
        .price-card:hover { transform:scale(1.02); }
        .price-badge { font-size:2rem; font-weight:800; color:var(--gold); margin:1rem 0; }
        .price-badge span { font-size:.85rem; color:var(--text-muted); font-weight:400; }

        /* FOOTER */
        footer { border-top:1px solid var(--border); padding:3rem 2rem; text-align:center; color:var(--text-muted); font-size:.9rem; }

        @media(max-width:768px) {
            .hero { grid-template-columns:1fr; text-align:center; padding:3rem 1.5rem; gap:2rem; }
            .hero-text h1 { font-size:2.5rem; }
            .hero-actions { justify-content:center; }
            .grid-3 { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

    <header>
        <a href="#" class="logo">⚔️ ML Joki Pro</a>
        <nav class="nav-links">
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#harga">Daftar Harga</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-gold btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-gold btn-sm">Daftar Sekarang</a>
            @endauth
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <span class="hero-badge">⚡ Garansi Bintang & Winrate Tinggi</span>
            <h1>Naikkan Rank Mobile Legends Anda Bersama <span>Joki Pro</span></h1>
            <p>Layanan joki Mobile Legends aman, cepat, dan terpercaya. Dikerjakan oleh Pro Player berpengalaman dengan sistem keamanan akun terbaik.</p>
            <div class="hero-actions">
                @auth
                    <a href="{{ route('customer.orders.create') }}" class="btn btn-gold">Pesan Joki Sekarang</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-gold">Daftar Sekarang</a>
                    <a href="#harga" class="btn btn-outline">Lihat Harga</a>
                @endauth
            </div>
        </div>
        <div style="display:flex; justify-content:center; align-items:center;">
            <div style="background:linear-gradient(135deg,rgba(245,197,24,0.1),rgba(255,107,53,0.1)); width:320px; height:320px; border-radius:50%; border:2px dashed var(--border); display:flex; align-items:center; justify-content:center; font-size:8rem;">
                🛡️
            </div>
        </div>
    </section>

    <section class="features" id="cara-kerja">
        <div class="section-title">
            <h2>Kenapa Memilih Kami?</h2>
            <p>Nikmati kemudahan menaikkan rank akun Mobile Legends Anda dengan layanan terbaik.</p>
        </div>
        <div class="grid-3">
            <div class="f-card">
                <div class="f-icon">🚀</div>
                <h3>Proses Sangat Cepat</h3>
                <p>Order langsung diproses setelah konfirmasi pembayaran dan dikerjakan secepat mungkin oleh joki profesional.</p>
            </div>
            <div class="f-card">
                <div class="f-icon">🔒</div>
                <h3>Keamanan Akun Terjamin</h3>
                <p>Kami menjamin kerahasiaan data akun Anda. Sandi dienkripsi dan joki dilarang keras menyalahgunakan akun.</p>
            </div>
            <div class="f-card">
                <div class="f-icon">🏆</div>
                <h3>Joki Pro Player</h3>
                <p>Dikerjakan oleh pemain Mythical Glory berpengalaman yang menjamin Winrate tinggi dan performa stabil.</p>
            </div>
        </div>
    </section>

    <section class="prices" id="harga">
        <div class="prices-container">
            <div class="section-title">
                <h2>Daftar Harga Per Bintang</h2>
                <p>Harga terjangkau dengan pelayanan bintang lima.</p>
            </div>
            <div class="prices-grid">
                @foreach($ranks as $rank)
                    <div class="price-card">
                        <h3>{{ $rank->name }}</h3>
                        <div class="price-badge">
                            Rp {{ number_format($rank->price_per_star, 0, ',', '.') }}
                            <span>/ bintang</span>
                        </div>
                        <p style="color:var(--text-muted); font-size:.85rem;">Pengerjaan cepat & aman</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; {{ date('Y') }} ML Joki Pro. All Rights Reserved. Terinspirasi dari gamer profesional.</p>
    </footer>

</body>
</html>
