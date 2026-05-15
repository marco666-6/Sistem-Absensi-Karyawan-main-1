<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Login</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tilt.js -->
    <script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.7.2/dist/vanilla-tilt.min.js"></script>

    <style>
        :root {
            --green-900: #052e16;
            --green-800: #14532d;
            --green-700: #15803d;
            --green-500: #22c55e;
            --green-400: #4ade80;
            --green-300: #86efac;
            --green-100: #dcfce7;
            --green-50:  #f0fdf4;
            --lime-400:  #a3e635;
            --emerald-400: #34d399;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--green-900);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* ── Background blobs ── */
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: blobFloat 12s ease-in-out infinite;
            pointer-events: none;
        }
        .blob-1 { width: 500px; height: 500px; background: var(--green-700); top: -150px; left: -100px; animation-delay: 0s; }
        .blob-2 { width: 400px; height: 400px; background: var(--emerald-400); bottom: -100px; right: -80px; animation-delay: -4s; }
        .blob-3 { width: 300px; height: 300px; background: var(--lime-400); top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: -8s; opacity: 0.15; }

        @keyframes blobFloat {
            0%,100% { transform: translate(0,0) scale(1); }
            33%      { transform: translate(30px,-20px) scale(1.05); }
            66%      { transform: translate(-20px,15px) scale(0.95); }
        }

        /* ── Grid overlay ── */
        .grid-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(34,197,94,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,197,94,.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* ── Card ── */
        .login-card {
            position: relative;
            z-index: 10;
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 860px;
            max-width: 95vw;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(34,197,94,.15);
            box-shadow: 0 40px 80px rgba(0,0,0,.5), 0 0 0 1px rgba(255,255,255,.05);
            animation: cardIn .8s cubic-bezier(.16,1,.3,1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(40px) scale(.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ══════════════════════════════
           LEFT PANEL
        ══════════════════════════════ */
        .left-panel {
            background: linear-gradient(145deg, #0d3320 0%, #052e16 40%, #0a2818 100%);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -60px; left: -60px;
            width: 240px; height: 240px;
            background: radial-gradient(circle, rgba(34,197,94,.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 180px; height: 180px;
            background: radial-gradient(circle, rgba(163,230,53,.15) 0%, transparent 70%);
            border-radius: 50%;
        }

      

        @keyframes logoPop {
            from { opacity: 0; transform: scale(.5); }
            to   { opacity: 1; transform: scale(1); }
        }

        .brand-name {
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -.5px;
        }

        .brand-name span { color: var(--green-400); }

        .brand-tagline {
            font-size: 13px;
            color: rgba(255,255,255,.45);
            margin-top: 8px;
            line-height: 1.7;
        }

        /* Feature list */
        .feature-list {
            list-style: none;
            margin-top: 36px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,.7);
            font-size: 13.5px;
            animation: featureIn .5s ease both;
        }
        .feature-item:nth-child(1) { animation-delay: .5s; }
        .feature-item:nth-child(2) { animation-delay: .6s; }
        .feature-item:nth-child(3) { animation-delay: .7s; }

        @keyframes featureIn {
            from { opacity: 0; transform: translateX(-16px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .feature-dot {
            width: 30px; height: 30px;
            flex-shrink: 0;
            background: rgba(34,197,94,.12);
            border: 1px solid rgba(34,197,94,.25);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        /* Status badge */
        .bottom-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(34,197,94,.08);
            border: 1px solid rgba(34,197,94,.2);
            border-radius: 100px;
            padding: 6px 14px;
            font-size: 11px;
            color: var(--green-400);
            font-family: 'DM Mono', monospace;
            animation: fadeUp .5s ease .9s both;
        }

        .badge-dot {
            width: 6px; height: 6px;
            background: var(--green-400);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%,100% { opacity: 1; }
            50%      { opacity: .4; }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ══════════════════════════════
           RIGHT PANEL
        ══════════════════════════════ */
        .right-panel {
            background: #ffffff;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Mobile logo */
        .mobile-logo {
            display: none;
            text-align: center;
            margin-bottom: 28px;
        }

        .mobile-logo-ring {
            width: 72px; height: 72px;
            border-radius: 50%;
            border: 2.5px solid rgba(34,197,94,.5);
            background: var(--green-50);
            box-shadow: 0 4px 16px rgba(34,197,94,.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .mobile-logo-ring img {
            width: 64px; height: 64px;
            border-radius: 50%;
            object-fit: cover;
        }

        .mobile-logo h2 {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            margin-top: 10px;
        }

        /* Form header */
        .form-title {
            font-size: 26px;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -.5px;
            animation: slideUp .5s ease .2s both;
        }

        .form-subtitle {
            font-size: 13.5px;
            color: #94a3b8;
            margin-top: 6px;
            margin-bottom: 32px;
            animation: slideUp .5s ease .3s both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Field */
        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 7px;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 20px;
        }

        .input-wrap:nth-of-type(1) { animation: slideUp .5s ease .35s both; }
        .input-wrap:nth-of-type(2) { animation: slideUp .5s ease .45s both; }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .gl-input {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background: #f1f5f9;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .gl-input:focus {
            border-color: var(--green-500);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(34,197,94,.1);
        }

        /* Remember row */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            animation: slideUp .5s ease .55s both;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #475569;
            cursor: pointer;
            font-weight: 500;
        }

        .remember-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--green-500);
            cursor: pointer;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--green-500) 0%, #16a34a 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            letter-spacing: .3px;
            box-shadow: 0 4px 16px rgba(34,197,94,.35);
            transition: transform .2s, box-shadow .2s;
            position: relative;
            overflow: hidden;
            animation: slideUp .5s ease .6s both;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
            transition: left .4s ease;
        }

        .btn-login:hover::before { left: 100%; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(34,197,94,.45); }
        .btn-login:active { transform: translateY(0); }

        /* Footer note */
        .footer-note {
            text-align: center;
            margin-top: 20px;
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            color: #cbd5e1;
            animation: fadeUp .5s ease .8s both;
        }

        .footer-note span { color: var(--green-700); }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .login-card { grid-template-columns: 1fr; }
            .left-panel  { display: none; }
            .mobile-logo { display: block; }
            .right-panel { padding: 36px 28px; }
        }
    </style>
</head>
<body class="antialiased">

    <!-- Animated background -->
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>
    <div class="grid-overlay"></div>

    <div class="min-h-screen flex items-center justify-center p-4" style="width:100%;">
        <div class="login-card"
             data-tilt data-tilt-max="8" data-tilt-speed="600"
             data-tilt-glare="true" data-tilt-max-glare="0.15">

            <!-- ═══════════════════════
                 KOLOM KIRI — Branding
            ═══════════════════════ -->
            <div class="left-panel">
                <div>

                    <div class="brand-name">
                        {{ config('app.name', 'My') }}
                    </div>
                    <div class="brand-tagline">
                        Selamat datang kembali 👋<br>
                        Silakan masuk untuk melanjutkan.
                    </div>

                    </ul>
                </div>

            </div>

            <!-- ═══════════════════════
                 KOLOM KANAN — Form
            ═══════════════════════ -->
            <div class="right-panel">

                <!-- Mobile Logo -->
                <div class="mobile-logo">
                    <a href="/">
                        <div class="mobile-logo-ring">
                            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }} Logo">
                        </div>
                    </a>
                    <h2>{{ config('app.name', 'Laravel') }}</h2>
                </div>

                <div class="form-title">Login ke Akun Anda</div>
                <div class="form-subtitle">Masukkan email dan password Anda.</div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <label class="field-label" for="email">Email</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <input id="email"
                               class="gl-input"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               required
                               autofocus
                               autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <label class="field-label" for="password">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input id="password"
                               class="gl-input"
                               type="password"
                               name="password"
                               placeholder="••••••••"
                               required
                               autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="remember-row">
                        <label class="remember-label" for="remember_me">
                            <input id="remember_me" type="checkbox" name="remember">
                            {{ __('Ingat saya') }}
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-login">
                        {{ __('Log In') }} →
                    </button>
                </form>

                <div class="footer-note">
                    Powered by <span>{{ config('app.name', 'Laravel') }}</span> · Green Modern UI
                </div>
            </div>

        </div>
    </div>

    <script>
        VanillaTilt.init(document.querySelectorAll("[data-tilt]"), {
            max: 8,
            speed: 600,
            glare: true,
            "max-glare": 0.15
        });
    </script>
</body>
</html>