<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight">
            {{ __('Dashboard Karyawan') }}
        </h2>
    </x-slot>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        .db-root {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(145deg, #0a2e1a 0%, #0f3d24 40%, #0a2e1a 100%);
            min-height: 100vh;
            padding: 32px 16px;
        }

        .db-inner {
            max-width: 480px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* --- Badge --- */
        .db-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(52, 211, 153, 0.12);
            border: 1px solid rgba(52, 211, 153, 0.25);
            color: #6ee7b7;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 100px;
        }

        .db-badge-dot {
            width: 6px;
            height: 6px;
            background: #34d399;
            border-radius: 50%;
            animation: db-pulse 1.8s ease-in-out infinite;
        }

        @keyframes db-pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.4; transform: scale(0.65); }
        }

        /* --- Alert --- */
        .db-alert-success {
            background: rgba(52, 211, 153, 0.10);
            border: 1px solid rgba(52, 211, 153, 0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #a7f3d0;
        }

        .db-alert-error {
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #fca5a5;
        }

        /* --- Main Card --- */
        .db-card-main {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(52, 211, 153, 0.18);
            border-radius: 22px;
            padding: 28px 24px;
            position: relative;
            overflow: hidden;
        }

        .db-card-main::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.07) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .db-welcome {
            font-size: 13px;
            color: #6ee7b7;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .db-name {
            font-size: 22px;
            font-weight: 800;
            color: #ecfdf5;
            letter-spacing: -0.4px;
            margin-bottom: 20px;
        }

        .db-divider {
            height: 1px;
            background: rgba(52, 211, 153, 0.15);
            margin-bottom: 20px;
        }

        /* --- Date & Clock --- */
        .db-date {
            font-size: 13px;
            color: #6ee7b7;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .db-clock {
            font-size: 52px;
            font-weight: 800;
            color: #f0fdf4;
            letter-spacing: -2px;
            font-variant-numeric: tabular-nums;
            line-height: 1;
            margin-bottom: 14px;
        }

        /* --- Status --- */
        .db-status-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }

        .db-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .db-status-dot.warning { background: #fbbf24; }
        .db-status-dot.success { background: #34d399; }
        .db-status-dot.idle    { background: rgba(167, 243, 208, 0.35); }

        .db-status-text {
            font-size: 13px;
            color: #a7f3d0;
            font-weight: 500;
        }

        /* --- Time Chips --- */
        .db-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 22px;
        }

        .db-chip {
            background: rgba(52, 211, 153, 0.10);
            border: 1px solid rgba(52, 211, 153, 0.20);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 12px;
            color: #a7f3d0;
            font-weight: 500;
        }

        .db-chip strong {
            color: #ecfdf5;
            font-weight: 700;
        }

        /* --- Buttons --- */
        .db-btn {
            display: block;
            width: 100%;
            padding: 15px 24px;
            border-radius: 14px;
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.01em;
            text-align: center;
            transition: transform 0.15s ease, opacity 0.15s ease;
            text-decoration: none;
        }

        .db-btn:active {
            transform: scale(0.98);
            opacity: 0.88;
        }

        .db-btn-masuk {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
        }

        .db-btn-masuk:hover { background: linear-gradient(135deg, #34d399, #10b981); }

        .db-btn-pulang {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
        }

        .db-btn-pulang:hover { background: linear-gradient(135deg, #fbbf24, #f59e0b); }

        .db-btn-done {
            background: rgba(52, 211, 153, 0.08);
            border: 1px solid rgba(52, 211, 153, 0.22);
            color: #6ee7b7;
            cursor: default;
            font-size: 14px;
            font-weight: 600;
        }

    
        /* --- Info Card --- */
        .db-card-info {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(52, 211, 153, 0.12);
            border-radius: 18px;
            padding: 20px 22px;
        }

        .db-info-title {
            font-size: 11px;
            font-weight: 700;
            color: #6ee7b7;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .db-info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .db-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #a7f3d0;
            line-height: 1.4;
        }

        .db-info-icon {
            width: 20px;
            height: 20px;
            background: rgba(52, 211, 153, 0.14);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
    </style>

    <div class="db-root">
        <div class="db-inner">

            {{-- Badge --}}
            <div>
                <span class="db-badge">
                    <span class="db-badge-dot"></span>
                    Sistem Aktif
                </span>
            </div>

            {{-- Alert Session --}}
            @if (session('status'))
                <div class="db-alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="db-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Main Card --}}
            <div class="db-card-main">

                <p class="db-welcome">Selamat datang,</p>
                <p class="db-name">{{ Auth::user()->name }}</p>

                <div class="db-divider"></div>

                {{-- Tanggal --}}
                <p class="db-date">
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </p>

                {{-- Jam Real-time --}}
                <p id="clock" class="db-clock">--:--:--</p>

                {{-- Status --}}
                @if ($todayAttendance && $todayAttendance->check_out_time)
                    <div class="db-status-row">
                        <div class="db-status-dot success"></div>
                        <span class="db-status-text">Absensi hari ini selesai</span>
                    </div>
                    <div class="db-chips">
                        <div class="db-chip">
                            Masuk &nbsp;<strong>{{ $todayAttendance->check_in_time }}</strong>
                        </div>
                        <div class="db-chip">
                            Pulang &nbsp;<strong>{{ $todayAttendance->check_out_time }}</strong>
                        </div>
                    </div>
                    <div class="db-btn db-btn-done">
                        ✓ Sudah absen masuk &amp; pulang
                    </div>

                @elseif ($todayAttendance)
                    <div class="db-status-row">
                        <div class="db-status-dot warning"></div>
                        <span class="db-status-text">Sudah absen masuk</span>
                    </div>
                    <div class="db-chips">
                        <div class="db-chip">
                            Masuk &nbsp;<strong>{{ $todayAttendance->check_in_time }}</strong>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('karyawan.attendance.store') }}">
                        @csrf
                        <input type="hidden" name="location" id="location">
                        <button type="submit" class="db-btn db-btn-pulang">
                            Absen Pulang
                        </button>
                    </form>
                  

                @else
                    <div class="db-status-row">
                        <div class="db-status-dot idle"></div>
                        <span class="db-status-text">Belum melakukan absensi hari ini</span>
                    </div>
                    <form method="POST" action="{{ route('karyawan.attendance.store') }}">
                        @csrf
                        <input type="hidden" name="location" id="location">
                        <button type="submit" class="db-btn db-btn-masuk">
                            Absen Masuk
                        </button>
                    </form>
                    
                @endif

            </div>

            {{-- Info Card --}}
            <div class="db-card-info">
                <p class="db-info-title">Panduan</p>
                <div class="db-info-list">
                    <div class="db-info-item">
                        <div class="db-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2">
                                <polyline points="2,5 4,7.5 8,2.5"/>
                            </svg>
                        </div>
                        Absen dilakukan hanya dengan 1 klik
                    </div>
                    <div class="db-info-item">
                        <div class="db-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2">
                                <polyline points="2,5 4,7.5 8,2.5"/>
                            </svg>
                        </div>
                        Sistem mencatat waktu secara otomatis
                    </div>
                    
                            </svg>
                        </div>
                       
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Scripts --}}
    <script>
        // Real-time clock
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const el = document.getElementById('clock');
            if (el) el.textContent = h + ':' + m + ':' + s;
        }
        setInterval(updateClock, 1000);
        updateClock();

       
    </script>

</x-app-layout>