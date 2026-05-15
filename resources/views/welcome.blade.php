<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Laravel') }} - PT. Wasyim Karya Bersama</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(145deg, #0a2e1a 0%, #0f3d24 40%, #071f12 100%);
            min-height: 100vh;
            color: #d1fae5;
        }

        .lp-wrap {
            position: relative;
            z-index: 1;
            max-width: 960px;
            margin: 0 auto;
            padding: 48px 24px 64px;
        }

        /* Nav */
        .lp-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 72px;
        }

        .lp-nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lp-nav-logo-dot {
            width: 10px; height: 10px;
            background: #34d399;
            border-radius: 50%;
            animation: lp-pulse 2s ease-in-out infinite;
        }

        @keyframes lp-pulse {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:0.4; transform:scale(0.6); }
        }

        .lp-nav-logo-text {
            font-size: 13px;
            font-weight: 700;
            color: #6ee7b7;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .lp-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 20px;
            border-radius: 12px;
            background: rgba(52,211,153,0.10);
            border: 1px solid rgba(52,211,153,0.22);
            color: #6ee7b7;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .lp-nav-link:hover {
            background: rgba(52,211,153,0.20);
            color: #ecfdf5;
        }

        /* Hero */
        .lp-hero {
            text-align: center;
            margin-bottom: 60px;
        }

        .lp-hero-title {
            font-size: clamp(28px, 5vw, 54px);
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: -0.03em;
            color: #ecfdf5;
        }

        .lp-hero-title .lp-accent {
            color: #34d399;
        }

        /* Divider */
        .lp-divider {
            height: 1px;
            background: rgba(52,211,153,0.12);
            margin-bottom: 48px;
        }

        /* Section label */
        .lp-section-label {
            font-size: 11px;
            font-weight: 700;
            color: #6ee7b7;
            letter-spacing: 0.10em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .lp-section-label::after {
            content:'';
            flex:1;
            height:1px;
            background: rgba(52,211,153,0.15);
        }

        /* About card */
        .lp-about {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(52,211,153,0.15);
            border-radius: 22px;
            padding: 32px 36px;
            margin-bottom: 48px;
            position: relative;
            overflow: hidden;
        }

        .lp-about-body {
            font-size: 14px;
            color: rgba(167,243,208,0.60);
            line-height: 1.85;
        }

        .lp-about-body strong {
            color: #a7f3d0;
        }

        /* Stats */
        .lp-stats {
            display: flex;
            gap: 24px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .lp-stat {
            background: rgba(52,211,153,0.07);
            border: 1px solid rgba(52,211,153,0.14);
            border-radius: 12px;
            padding: 12px 20px;
        }

        .lp-stat-num {
            font-size: 22px;
            font-weight: 800;
            color: #ecfdf5;
        }

        .lp-stat-label {
            font-size: 11px;
            color: rgba(167,243,208,0.45);
        }

        /* Feature grid */
        .lp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
            margin-bottom: 64px;
        }

        .lp-feature-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(52,211,153,0.13);
            border-radius: 18px;
            padding: 22px 20px;
        }

        .lp-feature-card:hover {
            border-color: rgba(52,211,153,0.32);
        }

        .lp-feature-icon {
            width: 42px;
            height: 42px;
            background: rgba(52,211,153,0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .lp-feature-title {
            font-size: 14px;
            font-weight: 700;
            color: #ecfdf5;
        }

        .lp-feature-desc {
            font-size: 12px;
            color: #a7f3d073;
            margin-top: 6px;
        }

        /* Footer */
        .lp-footer {
            text-align: center;
            font-size: 12px;
            color: rgba(167,243,208,0.25);
            padding-top: 24px;
            border-top: 1px solid rgba(52,211,153,0.10);
        }

        .lp-footer .heart { color: rgba(248,113,113,0.6); }

    </style>
</head>

<body>
    <div class="lp-wrap">

        {{-- Nav --}}
        <nav class="lp-nav">
            <div class="lp-nav-logo">
                <div class="lp-nav-logo-dot"></div>
                <span class="lp-nav-logo-text">PT. WKB</span>
            </div>

            @auth
                <a href="{{ url('/dashboard') }}" class="lp-nav-link">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="lp-nav-link">Log in</a>
            @endauth
        </nav>

        {{-- Hero (SUDAH DIHAPUS DOT/BADGE) --}}
        <header class="lp-hero">
            <h1 class="lp-hero-title">
                Pencatatan Kehadiran Karyawan<br>
                <span class="lp-accent">PT. Wasyim Karya Bersama</span>
            </h1>
        </header>

        <div class="lp-divider"></div>

        {{-- Tentang --}}
        <p class="lp-section-label">Tentang Kami</p>
        <div class="lp-about">
            <p class="lp-about-body">
                Didirikan pada tahun <strong>2015</strong> sebagai fabrikator dan erektor peralatan mekanik,
                <strong>PT. WKB</strong> kini telah bertransformasi menjadi salah satu kontraktor EPCIC darat & lepas pantai terkemuka di Indonesia.
                Dengan pengalaman puluhan tahun, kami mampu memberikan hasil yang paling menjanjikan dan selalu selangkah lebih maju dari para pesaing.
                Didukung oleh lebih dari <strong>1000 profesional</strong>, kami mampu mengatasi segala tantangan dan keterbatasan dalam industri EPCIC.
            </p>

            <div class="lp-stats">
                <div class="lp-stat">
                    <p class="lp-stat-num">2015</p>
                    <p class="lp-stat-label">Tahun Berdiri</p>
                </div>
                <div class="lp-stat">
                    <p class="lp-stat-num">1000+</p>
                    <p class="lp-stat-label">Profesional</p>
                </div>
                <div class="lp-stat">
                    <p class="lp-stat-num">EPCIC</p>
                    <p class="lp-stat-label">Spesialisasi</p>
                </div>
            </div>


        {{-- Footer --}}
        <footer class="lp-footer">
            <p>Dibuat dengan <span class="heart">❤</span></p>
        </footer>

    </div>
</body>
</html>