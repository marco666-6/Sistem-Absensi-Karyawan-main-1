<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <x-heroicon-s-clock class="w-5 h-5" style="color:#6ee7b7"/>
            <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Persetujuan Lembur</span>
            <span style="color:rgba(167,243,208,0.4); font-size:13px;">/ Daftar Pengajuan</span>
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
            --amber-border:rgba(251,191,36,0.22);
            --red:        #f87171;
            --red-bg:     rgba(248,113,113,0.08);
            --red-border: rgba(248,113,113,0.22);
            --orange:     #fb923c;
            --orange-bg:  rgba(251,146,60,0.08);
            --orange-border:rgba(251,146,60,0.22);
            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  14px;
        }
        * { box-sizing: border-box; }
        .ot-wrap { padding: 28px 24px; }

        /* ── Stat cards ── */
        .ot-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        @media(max-width:600px){ .ot-stats{ grid-template-columns: 1fr 1fr; } }

        .ot-stat {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            position: relative; overflow: hidden;
        }
        .ot-stat::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
        }
        .ot-stat.s-pending::before  { background: var(--amber); }
        .ot-stat.s-approved::before { background: var(--green-bright); }
        .ot-stat.s-rejected::before { background: var(--red); }

        .ot-stat-label { font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--text-faint); margin-bottom:8px; }
        .ot-stat-value { font-size:30px; font-weight:800; line-height:1; letter-spacing:-.02em; }
        .ot-stat.s-pending  .ot-stat-value { color: var(--amber); }
        .ot-stat.s-approved .ot-stat-value { color: var(--green-bright); }
        .ot-stat.s-rejected .ot-stat-value { color: var(--red); }
        .ot-stat-sub { font-size:11px; color:var(--text-faint); margin-top:5px; }

        /* ── Panel ── */
        .ot-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        /* ── Toolbar ── */
        .ot-toolbar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .ot-toolbar-title { font-size:13px; font-weight:600; color:var(--text-sec); display:flex; align-items:center; gap:8px; }
        .ot-pending-dot {
            width:7px; height:7px; border-radius:50%; background:var(--amber);
            box-shadow:0 0 6px var(--amber); flex-shrink:0;
            animation: pulse-dot 2s infinite;
        }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.35} }

        /* ── Flash ── */
        .ot-flash {
            margin: 16px 24px 0;
            display:flex; align-items:center; gap:10px;
            padding:10px 16px;
            background:rgba(110,231,183,0.08); border:1px solid rgba(110,231,183,0.22);
            border-radius:var(--radius-sm); font-size:13px; color:var(--green-bright);
        }

        /* ── Table ── */
        .ot-table-wrap { overflow-x:auto; }
        .ot-table { width:100%; border-collapse:collapse; font-size:13px; }

        .ot-table th {
            padding:11px 20px; text-align:left;
            font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase;
            color:var(--text-faint); background:var(--bg-raised);
            border-bottom:1px solid var(--border); white-space:nowrap;
        }
        .ot-table th.th-center { text-align:center; }

        .ot-table td {
            padding:14px 20px; border-bottom:1px solid var(--border);
            color:var(--text-sec); vertical-align:middle;
        }
        .ot-table tr:last-child td { border-bottom:none; }
        .ot-table tr:hover td { background:var(--bg-hover); }
        .ot-table td.td-center { text-align:center; }

        /* ── Name cell ── */
        .ot-avatar {
            width:30px; height:30px; border-radius:50%;
            background:rgba(110,231,183,0.10); border:1px solid var(--border-md);
            color:var(--green-bright); font-size:11px; font-weight:700;
            display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .ot-name { font-size:13px; font-weight:600; color:var(--text-primary); }

        /* ── Date / time ── */
        .ot-date { font-size:13px; color:var(--text-primary); font-weight:500; white-space:nowrap; }
        .ot-time {
            display:inline-flex; align-items:center; gap:5px;
            font-size:12px; color:var(--text-sec);
            background:var(--orange-bg); border:1px solid var(--orange-border);
            border-radius:4px; padding:3px 9px; white-space:nowrap;
        }

        /* ── Status badge ── */
        .ot-badge {
            display:inline-block; font-size:10px; font-weight:700;
            letter-spacing:.05em; text-transform:uppercase;
            border-radius:4px; padding:3px 10px;
        }
        .ot-badge.pending  { background:var(--amber-bg);  color:var(--amber);  border:1px solid var(--amber-border); }
        .ot-badge.approved { background:rgba(110,231,183,0.10); color:var(--green-bright); border:1px solid rgba(110,231,183,0.22); }
        .ot-badge.rejected { background:var(--red-bg);    color:var(--red);    border:1px solid var(--red-border); }

        /* ── Process button ── */
        .ot-proses-btn {
            display:inline-flex; align-items:center; gap:5px;
            background:transparent; border:1px solid var(--border-md);
            border-radius:var(--radius-sm); color:var(--text-sec);
            font-size:11px; font-weight:600; padding:6px 14px;
            text-decoration:none; transition:all .15s; white-space:nowrap;
        }
        .ot-proses-btn:hover {
            background:rgba(110,231,183,0.08);
            border-color:var(--border-act); color:var(--green-bright);
        }
        .ot-proses-btn.pending:hover {
            background:var(--amber-bg);
            border-color:var(--amber-border); color:var(--amber);
        }

        /* ── Empty ── */
        .ot-empty { text-align:center; padding:56px 20px; color:var(--text-faint); font-size:13px; }

        /* ── Pagination ── */
        .ot-pagination { padding:14px 24px; border-top:1px solid var(--border); background:var(--bg-raised); }

        /* ── Footer ── */
        .ot-footer {
            padding:13px 24px; border-top:1px solid var(--border);
            display:flex; justify-content:space-between; align-items:center;
            font-size:11px; color:var(--text-faint); background:var(--bg-raised);
        }
    </style>

    @php
        $totalPending  = $overtimes->getCollection()->where('status','pending')->count();
        $totalApproved = $overtimes->getCollection()->where('status','approved')->count();
        $totalRejected = $overtimes->getCollection()->where('status','rejected')->count();
    @endphp

    <div class="ot-wrap">

        {{-- Stat cards --}}
        <div class="ot-stats">
            <div class="ot-stat s-pending">
                <div class="ot-stat-label">Menunggu</div>
                <div class="ot-stat-value">{{ $totalPending }}</div>
                <div class="ot-stat-sub">perlu diproses</div>
            </div>
            <div class="ot-stat s-approved">
                <div class="ot-stat-label">Disetujui</div>
                <div class="ot-stat-value">{{ $totalApproved }}</div>
                <div class="ot-stat-sub">pengajuan diterima</div>
            </div>
            <div class="ot-stat s-rejected">
                <div class="ot-stat-label">Ditolak</div>
                <div class="ot-stat-value">{{ $totalRejected }}</div>
                <div class="ot-stat-sub">pengajuan ditolak</div>
            </div>
        </div>

        {{-- Main panel --}}
        <div class="ot-panel">

            {{-- Toolbar --}}
            <div class="ot-toolbar">
                <div class="ot-toolbar-title">
                    @if($totalPending > 0)
                        <span class="ot-pending-dot"></span>
                    @endif
                    Semua Pengajuan Lembur
                </div>
                @if($totalPending > 0)
                    <span style="font-size:11px; font-weight:600; color:var(--amber); background:var(--amber-bg); border:1px solid var(--amber-border); border-radius:20px; padding:3px 11px;">
                        {{ $totalPending }} menunggu persetujuan
                    </span>
                @endif
            </div>

            {{-- Flash --}}
            @if(session('status'))
                <div class="ot-flash">
                    <svg style="width:14px;height:14px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            {{-- Table --}}
            <div class="ot-table-wrap">
                <table class="ot-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Tanggal</th>
                            <th>Waktu Lembur</th>
                            <th class="th-center">Status</th>
                            <th class="th-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($overtimes as $overtime)
                            <tr>
                                {{-- Karyawan --}}
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div class="ot-avatar">{{ strtoupper(substr($overtime->user->name, 0, 1)) }}</div>
                                        <span class="ot-name">{{ $overtime->user->name }}</span>
                                    </div>
                                </td>

                                {{-- Tanggal --}}
                                <td>
                                    <span class="ot-date">
                                        {{ \Carbon\Carbon::parse($overtime->overtime_date)->translatedFormat('d M Y') }}
                                    </span>
                                </td>

                                {{-- Waktu --}}
                                <td>
                                    <span class="ot-time">
                                        <svg style="width:12px;height:12px;flex-shrink:0;opacity:.7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ \Carbon\Carbon::parse($overtime->start_time)->format('H:i') }} –
                                        {{ \Carbon\Carbon::parse($overtime->end_time)->format('H:i') }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="td-center">
                                    @php
                                        $st = $overtime->status;
                                        $label = match($st) { 'approved'=>'Disetujui', 'rejected'=>'Ditolak', default=>'Pending' };
                                    @endphp
                                    <span class="ot-badge {{ $st }}">{{ $label }}</span>
                                </td>

                                {{-- Aksi --}}
                                <td class="td-center">
                                    <a href="{{ route('atasan.overtime.edit', $overtime) }}"
                                       class="ot-proses-btn {{ $overtime->status === 'pending' ? 'pending' : '' }}">
                                        <svg style="width:11px;height:11px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                        </svg>
                                        {{ $overtime->status === 'pending' ? 'Proses' : 'Lihat' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="ot-empty">
                                        <div style="font-size:26px;opacity:.3;margin-bottom:10px">🕐</div>
                                        <div style="font-weight:600;color:var(--text-sec)">Tidak ada pengajuan lembur.</div>
                                        <div style="font-size:11px;margin-top:4px">Pengajuan dari karyawan akan muncul di sini.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($overtimes->hasPages())
                <div class="ot-pagination">{{ $overtimes->links() }}</div>
            @endif

            {{-- Footer --}}
            <div class="ot-footer">
                <span>{{ $overtimes->total() }} total pengajuan</span>
                <span>Halaman {{ $overtimes->currentPage() }} dari {{ $overtimes->lastPage() }}</span>
            </div>

        </div>
    </div>
</x-app-layout>