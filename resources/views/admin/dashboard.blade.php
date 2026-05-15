<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <p class="text-xs font-semibold tracking-[0.2em] uppercase mb-1" style="color: rgba(167,243,208,0.4);">
                    Selamat datang kembali
                </p>
                <h2 class="text-2xl font-black tracking-tight" style="color: #f0faf5;">
                    Dashboard <span style="color: #34d399;">Admin</span>
                </h2>
            </div>
            <div class="text-right hidden sm:block">
                <p class="text-xs font-medium" style="color: rgba(167,243,208,0.35);">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
                <p class="text-xs mt-0.5" style="color: rgba(167,243,208,0.25);">
                    PT. Wasyim Karya Bersama
                </p>
            </div>
        </div>
    </x-slot>

    <style>
        /* ─── GRID BENTO ─── */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 14px;
        }

        /* ─── BASE TILE ─── */
        .tile {
            background: #0d3320;
            border-radius: 18px;
            border: 1px solid rgba(167,243,208,0.1);
            position: relative;
            overflow: hidden;
            transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
        }
        .tile:hover {
            border-color: rgba(167,243,208,0.25);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }

        /* ─── STAT TILES ─── */
        .tile-stat {
            grid-column: span 6;
            padding: 24px;
            cursor: default;
        }
        @media (min-width: 1024px) {
            .tile-stat { grid-column: span 3; }
        }
        .tile-stat:hover { transform: translateY(-5px); }

        .tile-stat .big-number {
            font-size: 52px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.04em;
            color: #f0faf5;
            margin: 16px 0 6px;
        }
        .tile-stat .tile-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: rgba(167,243,208,0.4);
        }
        .tile-stat .tile-sub {
            font-size: 11px;
            color: rgba(167,243,208,0.28);
            margin-top: 2px;
        }
        .tile-icon-bg {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(167,243,208,0.08);
            border: 1px solid rgba(167,243,208,0.14);
        }

        /* Glow blobs per tile */
        .tile-stat::before {
            content: '';
            position: absolute;
            width: 120px; height: 120px;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.18;
            pointer-events: none;
            bottom: -30px; right: -20px;
        }
        .tile-stat.t1::before { background: #34d399; }
        .tile-stat.t2::before { background: #6ee7b7; }
        .tile-stat.t3::before { background: #fbbf24; }
        .tile-stat.t4::before { background: #f87171; }

        /* Pending tiles tinted border */
        .tile-stat.t3 { border-color: rgba(251,191,36,0.15); }
        .tile-stat.t4 { border-color: rgba(248,113,113,0.15); }
        .tile-stat.t3:hover { border-color: rgba(251,191,36,0.35); }
        .tile-stat.t4:hover { border-color: rgba(248,113,113,0.35); }

        .tile-stat.t3 .big-number { color: #fde68a; }
        .tile-stat.t4 .big-number { color: #fca5a5; }

        /* ─── ACTIVITY TILE ─── */
        .tile-activity {
            grid-column: span 12;
        }

        .act-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 26px 18px;
        }
        .act-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: rgba(167,243,208,0.5);
        }
        .act-count {
            font-size: 11px;
            font-weight: 700;
            color: #34d399;
            background: rgba(52,211,153,0.1);
            border: 1px solid rgba(52,211,153,0.2);
            padding: 4px 12px;
            border-radius: 100px;
        }

        /* Table-style rows */
        .act-table {
            width: 100%;
            border-collapse: collapse;
        }
        .act-table thead th {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(167,243,208,0.25);
            padding: 0 26px 10px;
            text-align: left;
            border-bottom: 1px solid rgba(167,243,208,0.06);
        }
        .act-table tbody tr {
            border-bottom: 1px solid rgba(167,243,208,0.05);
            transition: background 0.15s;
        }
        .act-table tbody tr:last-child { border-bottom: none; }
        .act-table tbody tr:hover { background: rgba(167,243,208,0.03); }
        .act-table tbody td {
            padding: 14px 26px;
            vertical-align: middle;
        }

        .act-avatar {
            width: 32px; height: 32px;
            border-radius: 8px;
            background: rgba(167,243,208,0.1);
            border: 1px solid rgba(167,243,208,0.18);
            color: #6ee7b7;
            font-size: 12px;
            font-weight: 800;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .act-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #d1fae5;
        }
        .act-user-role {
            font-size: 11px;
            color: rgba(167,243,208,0.3);
        }
        .act-action {
            font-size: 12.5px;
            color: rgba(232,245,238,0.5);
        }
        .act-ref {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            color: #34d399;
            background: rgba(52,211,153,0.08);
            border: 1px solid rgba(52,211,153,0.15);
            padding: 3px 8px;
            border-radius: 6px;
        }
        .act-type-badge {
            font-size: 10px;
            font-weight: 700;
            color: rgba(167,243,208,0.4);
            background: rgba(167,243,208,0.06);
            border: 1px solid rgba(167,243,208,0.1);
            padding: 3px 8px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .act-time-text {
            font-size: 11px;
            color: rgba(167,243,208,0.28);
            white-space: nowrap;
        }

        /* ─── EMPTY ─── */
        .empty-wrap {
            padding: 60px 24px;
            text-align: center;
        }
        .empty-ring {
            width: 56px; height: 56px;
            border-radius: 50%;
            border: 2px dashed rgba(167,243,208,0.2);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .empty-msg {
            font-size: 13px;
            color: rgba(167,243,208,0.25);
        }

        /* ─── ANIMATIONS ─── */
        @keyframes riseIn {
            from { opacity: 0; transform: translateY(18px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .tile { animation: riseIn 0.45s ease both; }
        .tile-stat.t1 { animation-delay: 0.04s; }
        .tile-stat.t2 { animation-delay: 0.09s; }
        .tile-stat.t3 { animation-delay: 0.14s; }
        .tile-stat.t4 { animation-delay: 0.19s; }
        .tile-activity { animation-delay: 0.26s; }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bento-grid">

                {{-- ── TILE 1: Total Karyawan ── --}}
                <div class="tile tile-stat t1">
                    <div class="tile-icon-bg">
                        <x-heroicon-o-users class="w-5 h-5" style="color:#6ee7b7;" />
                    </div>
                    <p class="big-number">{{ $totalKaryawan }}</p>
                    <p class="tile-label">Total Karyawan</p>
                    <p class="tile-sub">Terdaftar di sistem</p>
                </div>

                {{-- ── TILE 2: Total Atasan ── --}}
                <div class="tile tile-stat t2">
                    <div class="tile-icon-bg">
                        <x-heroicon-o-user-group class="w-5 h-5" style="color:#6ee7b7;" />
                    </div>
                    <p class="big-number">{{ $totalAtasan }}</p>
                    <p class="tile-label">Total Atasan</p>
                    <p class="tile-sub">Supervisor aktif</p>
                </div>

                {{-- ── TILE 3: Cuti Pending ── --}}
                <div class="tile tile-stat t3">
                    <div class="tile-icon-bg" style="background:rgba(251,191,36,0.08); border-color:rgba(251,191,36,0.15);">
                        <x-heroicon-o-document-text class="w-5 h-5" style="color:#fbbf24;" />
                    </div>
                    <p class="big-number">{{ $pendingLeaves }}</p>
                    <p class="tile-label">Cuti Pending</p>
                    <p class="tile-sub">Menunggu persetujuan</p>
                </div>

                {{-- ── TILE 4: Lembur Pending ── --}}
                <div class="tile tile-stat t4">
                    <div class="tile-icon-bg" style="background:rgba(248,113,113,0.08); border-color:rgba(248,113,113,0.15);">
                        <x-heroicon-o-clock class="w-5 h-5" style="color:#f87171;" />
                    </div>
                    <p class="big-number">{{ $pendingOvertimes }}</p>
                    <p class="tile-label">Lembur Pending</p>
                    <p class="tile-sub">Butuh ditinjau</p>
                </div>

                {{-- ── TILE: Aktivitas ── --}}
                <div class="tile tile-activity">
                    <div class="act-header">
                        <span class="act-title">Aktivitas Terbaru</span>
                        <span class="act-count">{{ $recentLogs->count() }} entri</span>
                    </div>

                    @forelse ($recentLogs as $log)
                        @if ($loop->first)
                        <table class="act-table">
                            <thead>
                                <tr>
                                    <th>Pengguna</th>
                                    <th>Aksi</th>
                                    <th>Referensi</th>
                                    <th>Modul</th>
                                    <th style="text-align:right;">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                        @endif

                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="act-avatar">
                                            {{ substr($log->user->name ?? 'S', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="act-user-name">{{ $log->user->name ?? 'Sistem' }}</p>
                                            <p class="act-user-role">{{ $log->user->role ?? '—' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="act-action">{{ str_replace('_', ' ', $log->activity) }}</span>
                                </td>
                                <td>
                                    <span class="act-ref"># {{ $log->auditable_id }}</span>
                                </td>
                                <td>
                                    <span class="act-type-badge">{{ class_basename($log->auditable_type) }}</span>
                                </td>
                                <td style="text-align:right;">
                                    <span class="act-time-text">{{ $log->created_at->diffForHumans() }}</span>
                                </td>
                            </tr>

                        @if ($loop->last)
                            </tbody>
                        </table>
                        @endif

                    @empty
                        <div class="empty-wrap">
                            <div class="empty-ring">
                                <x-heroicon-o-inbox class="w-5 h-5" style="color:rgba(167,243,208,0.3);" />
                            </div>
                            <p class="empty-msg">Belum ada aktivitas tercatat.</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>