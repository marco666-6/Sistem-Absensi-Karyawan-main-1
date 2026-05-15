<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <x-heroicon-s-chart-bar class="w-5 h-5" style="color:#6ee7b7"/>
            <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Dashboard</span>
            <span style="color:rgba(167,243,208,0.4); font-size:13px;">/ Atasan</span>
        </div>
    </x-slot>

    <style>
        :root {
            --bg-surface: #0d2b1a;
            --bg-raised:  #122e1d;
            --bg-hover:   #163522;
            --border:     rgba(110,231,183,0.10);
            --border-md:  rgba(110,231,183,0.18);
            --border-act: rgba(110,231,183,0.40);
            --green-bright:#6ee7b7;
            --text-primary:#e8fff5;
            --text-sec:   rgba(167,243,208,0.65);
            --text-faint: rgba(167,243,208,0.30);
            --amber:      #fbbf24;
            --amber-bg:   rgba(251,191,36,0.08);
            --amber-border:rgba(251,191,36,0.20);
            --orange:     #fb923c;
            --orange-bg:  rgba(251,146,60,0.08);
            --orange-border:rgba(251,146,60,0.20);
            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  14px;
        }
        * { box-sizing: border-box; }
        .db-wrap { padding: 28px 24px; display: flex; flex-direction: column; gap: 20px; }

        /* ── Welcome card ── */
        .db-welcome {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px 28px;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 16px;
            position: relative; overflow: hidden;
        }
        .db-welcome::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, var(--green-bright), transparent);
        }
        .db-welcome-text h3 {
            font-size: 18px; font-weight: 700; color: var(--text-primary); margin: 0 0 4px;
        }
        .db-welcome-text p {
            font-size: 13px; color: var(--text-faint); margin: 0;
        }
        .db-welcome-date {
            font-size: 12px; color: var(--text-faint); text-align: right; white-space: nowrap;
        }
        .db-welcome-date strong { display: block; font-size: 14px; color: var(--green-bright); font-weight: 600; }

        /* ── Stat cards ── */
        .db-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        @media(max-width:500px){ .db-stats{ grid-template-columns: 1fr; } }

        .db-stat {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            display: flex; align-items: center; gap: 16px;
            position: relative; overflow: hidden;
            transition: border-color .15s;
        }
        .db-stat:hover { border-color: var(--border-md); }
        .db-stat::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
        }
        .db-stat.s-cuti::before   { background: var(--amber); }
        .db-stat.s-lembur::before { background: var(--orange); }

        .db-stat-icon {
            width: 46px; height: 46px; border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .db-stat.s-cuti   .db-stat-icon { background: var(--amber-bg);  border: 1px solid var(--amber-border); }
        .db-stat.s-lembur .db-stat-icon { background: var(--orange-bg); border: 1px solid var(--orange-border); }

        .db-stat-label { font-size: 11px; font-weight: 600; letter-spacing: 0.07em; text-transform: uppercase; color: var(--text-faint); margin-bottom: 6px; }
        .db-stat-value { font-size: 34px; font-weight: 800; line-height: 1; letter-spacing: -0.02em; }
        .db-stat.s-cuti   .db-stat-value { color: var(--amber); }
        .db-stat.s-lembur .db-stat-value { color: var(--orange); }
        .db-stat-sub { font-size: 11px; color: var(--text-faint); margin-top: 5px; }

        /* ── Approval panel ── */
        .db-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .db-panel-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .db-panel-title {
            font-size: 13px; font-weight: 600; color: var(--text-sec);
            display: flex; align-items: center; gap: 8px;
        }
        .db-pending-dot {
            width: 7px; height: 7px; border-radius: 50%; background: var(--amber);
            box-shadow: 0 0 6px var(--amber); flex-shrink: 0;
            animation: pulse-dot 2s infinite;
        }
        @keyframes pulse-dot {
            0%,100% { opacity: 1; }
            50%      { opacity: .4; }
        }
        .db-total-badge {
            font-size: 11px; font-weight: 600; color: var(--amber);
            background: var(--amber-bg); border: 1px solid var(--amber-border);
            border-radius: 20px; padding: 2px 10px;
        }

        /* ── Section label inside list ── */
        .db-section-label {
            padding: 8px 24px;
            font-size: 10px; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase;
            color: var(--text-faint); background: var(--bg-raised);
            border-bottom: 1px solid var(--border);
        }

        /* ── Request item ── */
        .db-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 24px; gap: 16px;
            border-bottom: 1px solid var(--border);
            transition: background .1s;
        }
        .db-item:last-child { border-bottom: none; }
        .db-item:hover { background: var(--bg-hover); }

        .db-item-left { display: flex; align-items: center; gap: 12px; flex: 1; min-width: 0; }

        .db-item-icon {
            width: 36px; height: 36px; border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .db-item-icon.cuti   { background: var(--amber-bg);  border: 1px solid var(--amber-border); }
        .db-item-icon.lembur { background: var(--orange-bg); border: 1px solid var(--orange-border); }

        .db-item-name {
            font-size: 13px; font-weight: 600; color: var(--text-primary);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .db-item-meta { font-size: 11px; color: var(--text-faint); margin-top: 2px; }

        .db-item-type {
            display: inline-block;
            font-size: 10px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
            border-radius: 4px; padding: 2px 8px; flex-shrink: 0;
        }
        .db-item-type.cuti   { background: var(--amber-bg);  color: var(--amber);  border: 1px solid var(--amber-border); }
        .db-item-type.lembur { background: var(--orange-bg); color: var(--orange); border: 1px solid var(--orange-border); }

        .db-proses-btn {
            display: inline-flex; align-items: center; gap: 5px;
            background: transparent; border: 1px solid var(--border-md);
            border-radius: var(--radius-sm); color: var(--text-sec);
            font-size: 11px; font-weight: 600; padding: 5px 13px;
            text-decoration: none; white-space: nowrap;
            transition: all .15s; flex-shrink: 0;
        }
        .db-proses-btn:hover {
            background: rgba(110,231,183,0.08);
            border-color: var(--border-act); color: var(--green-bright);
        }

        /* ── Empty state ── */
        .db-empty {
            text-align: center; padding: 48px 20px;
            color: var(--text-faint); font-size: 13px;
        }
        .db-empty-icon { font-size: 26px; opacity: .35; margin-bottom: 10px; }
    </style>

    <div class="db-wrap">

        {{-- Welcome --}}
        <div class="db-welcome">
            <div class="db-welcome-text">
                <h3>Selamat datang, {{ Auth::user()->name }} 👋</h3>
                <p>Berikut ringkasan tugas dan status pengajuan tim Anda.</p>
            </div>
            <div class="db-welcome-date">
                <strong>{{ now()->translatedFormat('l') }}</strong>
                {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>

        {{-- Stat cards --}}
        <div class="db-stats">
            <div class="db-stat s-cuti">
                <div class="db-stat-icon">
                    <x-heroicon-o-document-text class="w-5 h-5" style="color:#fbbf24"/>
                </div>
                <div>
                    <div class="db-stat-label">Cuti & Izin Pending</div>
                    <div class="db-stat-value">{{ $pendingLeaves }}</div>
                    <div class="db-stat-sub">menunggu persetujuan</div>
                </div>
            </div>
            <div class="db-stat s-lembur">
                <div class="db-stat-icon">
                    <x-heroicon-o-clock class="w-5 h-5" style="color:#fb923c"/>
                </div>
                <div>
                    <div class="db-stat-label">Lembur Pending</div>
                    <div class="db-stat-value">{{ $pendingOvertimes }}</div>
                    <div class="db-stat-sub">menunggu persetujuan</div>
                </div>
            </div>
        </div>

        {{-- Approval queue --}}
        <div class="db-panel">
            <div class="db-panel-header">
                <div class="db-panel-title">
                    @if(!$recentLeaves->isEmpty() || !$recentOvertimes->isEmpty())
                        <span class="db-pending-dot"></span>
                    @endif
                    Antrian Persetujuan
                </div>
                @php $totalPending = $recentLeaves->count() + $recentOvertimes->count(); @endphp
                @if($totalPending > 0)
                    <span class="db-total-badge">{{ $totalPending }} pengajuan</span>
                @endif
            </div>

            @if($recentLeaves->isEmpty() && $recentOvertimes->isEmpty())
                <div class="db-empty">
                    <div class="db-empty-icon">✅</div>
                    <div style="font-weight:600; color:var(--text-sec);">Semua sudah beres!</div>
                    <div style="font-size:11px; margin-top:4px;">Tidak ada pengajuan yang menunggu persetujuan.</div>
                </div>
            @else

                {{-- Cuti section --}}
                @if(!$recentLeaves->isEmpty())
                    <div class="db-section-label">Cuti & Izin — {{ $recentLeaves->count() }} pengajuan</div>
                    @foreach ($recentLeaves as $leave)
                        <div class="db-item">
                            <div class="db-item-left">
                                <div class="db-item-icon cuti">
                                    <x-heroicon-s-document-text class="w-4 h-4" style="color:#fbbf24"/>
                                </div>
                                <div style="min-width:0">
                                    <div class="db-item-name">{{ $leave->user->name }}</div>
                                    <div class="db-item-meta">
                                        {{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} –
                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}
                                    </div>
                                </div>
                                <span class="db-item-type cuti">{{ $leave->type }}</span>
                            </div>
                            <a href="{{ route('atasan.leaves.edit', $leave) }}" class="db-proses-btn">
                                <svg style="width:12px;height:12px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                                Proses
                            </a>
                        </div>
                    @endforeach
                @endif

                {{-- Lembur section --}}
                @if(!$recentOvertimes->isEmpty())
                    <div class="db-section-label">Lembur — {{ $recentOvertimes->count() }} pengajuan</div>
                    @foreach ($recentOvertimes as $overtime)
                        <div class="db-item">
                            <div class="db-item-left">
                                <div class="db-item-icon lembur">
                                    <x-heroicon-s-clock class="w-4 h-4" style="color:#fb923c"/>
                                </div>
                                <div style="min-width:0">
                                    <div class="db-item-name">{{ $overtime->user->name }}</div>
                                    <div class="db-item-meta">
                                        {{ \Carbon\Carbon::parse($overtime->overtime_date)->format('d M Y') }}
                                    </div>
                                </div>
                                <span class="db-item-type lembur">Lembur</span>
                            </div>
                            <a href="{{ route('atasan.overtime.edit', $overtime) }}" class="db-proses-btn">
                                <svg style="width:12px;height:12px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                                Proses
                            </a>
                        </div>
                    @endforeach
                @endif

            @endif
        </div>

    </div>
</x-app-layout>