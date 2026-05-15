<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <x-heroicon-s-document-text class="w-5 h-5" style="color:#6ee7b7"/>
            <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Persetujuan Cuti & Izin</span>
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
            --blue:       #60a5fa;
            --blue-bg:    rgba(96,165,250,0.08);
            --blue-border:rgba(96,165,250,0.22);
            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  14px;
        }
        * { box-sizing: border-box; }
        .lv-wrap { padding: 28px 24px; }

        /* ── Stat cards ── */
        .lv-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        @media(max-width:600px){ .lv-stats{ grid-template-columns: 1fr 1fr; } }

        .lv-stat {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            position: relative; overflow: hidden;
        }
        .lv-stat::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
        }
        .lv-stat.s-pending::before  { background: var(--amber); }
        .lv-stat.s-approved::before { background: var(--green-bright); }
        .lv-stat.s-rejected::before { background: var(--red); }

        .lv-stat-label { font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--text-faint); margin-bottom:8px; }
        .lv-stat-value { font-size:30px; font-weight:800; line-height:1; letter-spacing:-.02em; }
        .lv-stat.s-pending  .lv-stat-value { color: var(--amber); }
        .lv-stat.s-approved .lv-stat-value { color: var(--green-bright); }
        .lv-stat.s-rejected .lv-stat-value { color: var(--red); }
        .lv-stat-sub { font-size:11px; color:var(--text-faint); margin-top:5px; }

        /* ── Panel ── */
        .lv-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        /* ── Toolbar ── */
        .lv-toolbar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .lv-toolbar-title {
            font-size:13px; font-weight:600; color:var(--text-sec);
            display:flex; align-items:center; gap:8px;
        }
        .lv-pending-dot {
            width:7px; height:7px; border-radius:50%; background:var(--amber);
            box-shadow:0 0 6px var(--amber); flex-shrink:0;
            animation: pulse-dot 2s infinite;
        }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.35} }

        /* ── Flash ── */
        .lv-flash {
            margin: 16px 24px 0;
            display:flex; align-items:center; gap:10px;
            padding:10px 16px;
            background:rgba(110,231,183,0.08); border:1px solid rgba(110,231,183,0.22);
            border-radius:var(--radius-sm); font-size:13px; color:var(--green-bright);
        }

        /* ── Table ── */
        .lv-table-wrap { overflow-x:auto; }
        .lv-table { width:100%; border-collapse:collapse; font-size:13px; }

        .lv-table th {
            padding:11px 20px; text-align:left;
            font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase;
            color:var(--text-faint); background:var(--bg-raised);
            border-bottom:1px solid var(--border); white-space:nowrap;
        }
        .lv-table th.th-center { text-align:center; }

        .lv-table td {
            padding:14px 20px; border-bottom:1px solid var(--border);
            color:var(--text-sec); vertical-align:middle;
        }
        .lv-table tr:last-child td { border-bottom:none; }
        .lv-table tr:hover td { background:var(--bg-hover); }
        .lv-table td.td-center { text-align:center; }

        /* ── Name cell ── */
        .lv-avatar {
            width:30px; height:30px; border-radius:50%;
            background:rgba(110,231,183,0.10); border:1px solid var(--border-md);
            color:var(--green-bright); font-size:11px; font-weight:700;
            display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .lv-name { font-size:13px; font-weight:600; color:var(--text-primary); }

        /* ── Type badge ── */
        .lv-type {
            display:inline-block; font-size:10px; font-weight:700;
            letter-spacing:.04em; text-transform:uppercase;
            border-radius:4px; padding:3px 9px;
            background:rgba(110,231,183,0.08); color:var(--green-bright);
            border:1px solid rgba(110,231,183,0.18);
        }

        /* ── Date range ── */
        .lv-date {
            font-size:12px; color:var(--text-primary); font-weight:500; white-space:nowrap;
        }
        .lv-date-sep { color:var(--text-faint); margin:0 4px; }

        /* ── Proof link ── */
        .lv-proof {
            display:inline-flex; align-items:center; gap:5px;
            font-size:11px; font-weight:600; color:var(--blue);
            background:var(--blue-bg); border:1px solid var(--blue-border);
            border-radius:4px; padding:3px 9px; text-decoration:none;
            transition: opacity .15s;
        }
        .lv-proof:hover { opacity:.8; }
        .lv-no-proof { font-size:12px; color:var(--text-faint); }

        /* ── Status badge ── */
        .lv-badge {
            display:inline-block; font-size:10px; font-weight:700;
            letter-spacing:.05em; text-transform:uppercase;
            border-radius:4px; padding:3px 10px;
        }
        .lv-badge.pending  { background:var(--amber-bg);  color:var(--amber);  border:1px solid var(--amber-border); }
        .lv-badge.approved { background:rgba(110,231,183,0.10); color:var(--green-bright); border:1px solid rgba(110,231,183,0.22); }
        .lv-badge.rejected { background:var(--red-bg);    color:var(--red);    border:1px solid var(--red-border); }

        /* ── Process button ── */
        .lv-proses-btn {
            display:inline-flex; align-items:center; gap:5px;
            background:transparent; border:1px solid var(--border-md);
            border-radius:var(--radius-sm); color:var(--text-sec);
            font-size:11px; font-weight:600; padding:6px 14px;
            text-decoration:none; transition:all .15s; white-space:nowrap;
        }
        .lv-proses-btn:hover {
            background:rgba(110,231,183,0.08);
            border-color:var(--border-act); color:var(--green-bright);
        }
        .lv-proses-btn.pending:hover {
            background:var(--amber-bg);
            border-color:var(--amber-border); color:var(--amber);
        }

        /* ── Empty ── */
        .lv-empty { text-align:center; padding:56px 20px; color:var(--text-faint); font-size:13px; }

        /* ── Pagination ── */
        .lv-pagination { padding:14px 24px; border-top:1px solid var(--border); background:var(--bg-raised); }

        /* ── Footer ── */
        .lv-footer {
            padding:13px 24px; border-top:1px solid var(--border);
            display:flex; justify-content:space-between; align-items:center;
            font-size:11px; color:var(--text-faint); background:var(--bg-raised);
        }
    </style>

    @php
        $totalPending  = $leaves->getCollection()->where('status','pending')->count();
        $totalApproved = $leaves->getCollection()->where('status','approved')->count();
        $totalRejected = $leaves->getCollection()->where('status','rejected')->count();
    @endphp

    <div class="lv-wrap">

        {{-- Stat cards --}}
        <div class="lv-stats">
            <div class="lv-stat s-pending">
                <div class="lv-stat-label">Menunggu</div>
                <div class="lv-stat-value">{{ $totalPending }}</div>
                <div class="lv-stat-sub">perlu diproses</div>
            </div>
            <div class="lv-stat s-approved">
                <div class="lv-stat-label">Disetujui</div>
                <div class="lv-stat-value">{{ $totalApproved }}</div>
                <div class="lv-stat-sub">pengajuan diterima</div>
            </div>
            <div class="lv-stat s-rejected">
                <div class="lv-stat-label">Ditolak</div>
                <div class="lv-stat-value">{{ $totalRejected }}</div>
                <div class="lv-stat-sub">pengajuan ditolak</div>
            </div>
        </div>

        {{-- Main panel --}}
        <div class="lv-panel">

            {{-- Toolbar --}}
            <div class="lv-toolbar">
                <div class="lv-toolbar-title">
                    @if($totalPending > 0)
                        <span class="lv-pending-dot"></span>
                    @endif
                    Semua Pengajuan Cuti & Izin
                </div>
                @if($totalPending > 0)
                    <span style="font-size:11px; font-weight:600; color:var(--amber); background:var(--amber-bg); border:1px solid var(--amber-border); border-radius:20px; padding:3px 11px;">
                        {{ $totalPending }} menunggu persetujuan
                    </span>
                @endif
            </div>

            {{-- Flash --}}
            @if(session('status'))
                <div class="lv-flash">
                    <svg style="width:14px;height:14px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            {{-- Table --}}
            <div class="lv-table-wrap">
                <table class="lv-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Jenis</th>
                            <th>Periode</th>
                            <th class="th-center">Bukti</th>
                            <th class="th-center">Status</th>
                            <th class="th-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leaves as $leave)
                            <tr>
                                {{-- Karyawan --}}
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div class="lv-avatar">{{ strtoupper(substr($leave->user->name, 0, 1)) }}</div>
                                        <span class="lv-name">{{ $leave->user->name }}</span>
                                    </div>
                                </td>

                                {{-- Jenis --}}
                                <td>
                                    <span class="lv-type">{{ ucfirst($leave->type) }}</span>
                                </td>

                                {{-- Periode --}}
                                <td>
                                    <span class="lv-date">
                                        {{ \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d M Y') }}
                                        <span class="lv-date-sep">–</span>
                                        {{ \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d M Y') }}
                                    </span>
                                </td>

                                {{-- Bukti --}}
                                <td class="td-center">
                                    @if($leave->proof_document)
                                        <a href="{{ asset('storage/' . $leave->proof_document) }}" target="_blank" class="lv-proof">
                                            <svg style="width:11px;height:11px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Lihat
                                        </a>
                                    @else
                                        <span class="lv-no-proof">—</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="td-center">
                                    @php
                                        $st = $leave->status;
                                        $label = match($st) { 'approved'=>'Disetujui', 'rejected'=>'Ditolak', default=>'Pending' };
                                    @endphp
                                    <span class="lv-badge {{ $st }}">{{ $label }}</span>
                                </td>

                                {{-- Aksi --}}
                                <td class="td-center">
                                    <a href="{{ route('atasan.leaves.edit', $leave) }}"
                                       class="lv-proses-btn {{ $leave->status === 'pending' ? 'pending' : '' }}">
                                        <svg style="width:11px;height:11px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                        </svg>
                                        {{ $leave->status === 'pending' ? 'Proses' : 'Lihat' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="lv-empty">
                                        <div style="font-size:26px;opacity:.3;margin-bottom:10px">📄</div>
                                        <div style="font-weight:600;color:var(--text-sec)">Tidak ada pengajuan cuti atau izin.</div>
                                        <div style="font-size:11px;margin-top:4px">Pengajuan dari karyawan akan muncul di sini.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($leaves->hasPages())
                <div class="lv-pagination">{{ $leaves->links() }}</div>
            @endif

            {{-- Footer --}}
            <div class="lv-footer">
                <span>{{ $leaves->total() }} total pengajuan</span>
                <span>Halaman {{ $leaves->currentPage() }} dari {{ $leaves->lastPage() }}</span>
            </div>

        </div>
    </div>
</x-app-layout>