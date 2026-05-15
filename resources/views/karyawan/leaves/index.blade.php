<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight">
            {{ __('Riwayat Cuti & Izin') }}
        </h2>
    </x-slot>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        .lv-root {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(145deg, #0a2e1a 0%, #0f3d24 40%, #0a2e1a 100%);
            min-height: 100vh;
            padding: 32px 16px;
        }

        .lv-inner {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* --- Badge --- */
        .lv-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(52,211,153,0.12);
            border: 1px solid rgba(52,211,153,0.25);
            color: #6ee7b7;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 100px;
        }

        .lv-badge-dot {
            width: 6px; height: 6px;
            background: #34d399;
            border-radius: 50%;
            animation: lv-pulse 1.8s ease-in-out infinite;
        }

        @keyframes lv-pulse {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:0.4; transform:scale(0.65); }
        }

        /* --- Top row --- */
        .lv-toprow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .lv-heading {
            font-size: 20px;
            font-weight: 800;
            color: #ecfdf5;
            letter-spacing: -0.3px;
        }

        .lv-btn-new {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.15s, transform 0.15s;
        }

        .lv-btn-new:hover  { opacity: 0.9; }
        .lv-btn-new:active { transform: scale(0.97); }

        /* --- Alert --- */
        .lv-alert {
            background: rgba(52,211,153,0.10);
            border: 1px solid rgba(52,211,153,0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #a7f3d0;
        }

        /* --- Card --- */
        .lv-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(52,211,153,0.18);
            border-radius: 22px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .lv-card::before {
            content:'';
            position:absolute;
            top:-70px; right:-70px;
            width:200px; height:200px;
            background: radial-gradient(circle, rgba(52,211,153,0.07) 0%, transparent 70%);
            border-radius:50%;
            pointer-events:none;
        }

        .lv-divider {
            height: 1px;
            background: rgba(52,211,153,0.15);
            margin: 16px 0;
        }

        /* --- Table --- */
        .lv-table-wrap {
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid rgba(52,211,153,0.14);
        }

        table.lv-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .lv-table thead tr {
            background: rgba(52,211,153,0.08);
        }

        .lv-table th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #6ee7b7;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .lv-table td {
            padding: 13px 16px;
            color: #d1fae5;
            border-top: 1px solid rgba(52,211,153,0.10);
            vertical-align: middle;
        }

        .lv-table tbody tr:hover {
            background: rgba(52,211,153,0.04);
        }

        .lv-table .lv-empty td {
            text-align: center;
            padding: 40px 16px;
            color: rgba(167,243,208,0.4);
            font-size: 14px;
        }

        /* --- Type pill --- */
        .lv-type {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
        }

        .lv-type-cuti  { background: rgba(52,211,153,0.15); color: #6ee7b7; border: 1px solid rgba(52,211,153,0.25); }
        .lv-type-izin  { background: rgba(251,191,36,0.15);  color: #fde68a; border: 1px solid rgba(251,191,36,0.25); }
        .lv-type-sakit { background: rgba(239,68,68,0.15);   color: #fca5a5; border: 1px solid rgba(239,68,68,0.25); }

        /* --- Status badge --- */
        .lv-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
        }

        .lv-status-dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }

        .lv-status-pending  { background: rgba(251,191,36,0.15); color: #fde68a; }
        .lv-status-pending  .lv-status-dot { background: #fbbf24; }

        .lv-status-approved { background: rgba(52,211,153,0.15); color: #6ee7b7; }
        .lv-status-approved .lv-status-dot { background: #34d399; }

        .lv-status-rejected { background: rgba(239,68,68,0.15); color: #fca5a5; }
        .lv-status-rejected .lv-status-dot { background: #f87171; }

        /* --- Proof link --- */
        .lv-link {
            color: #6ee7b7;
            font-weight: 600;
            text-decoration: none;
            font-size: 12px;
            border-bottom: 1px solid rgba(52,211,153,0.3);
            transition: color 0.15s;
        }

        .lv-link:hover { color: #a7f3d0; }

        .lv-none {
            color: rgba(167,243,208,0.3);
            font-size: 13px;
        }

        /* --- Notes --- */
        .lv-notes {
            font-size: 12px;
            color: rgba(209,250,229,0.7);
            max-width: 200px;
        }

        /* --- Pagination override --- */
        .lv-pagination nav {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        /* --- Info card --- */
        .lv-info-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(52,211,153,0.12);
            border-radius: 22px;
            padding: 24px;
        }

        .lv-info-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .lv-info-icon-wrap {
            width: 40px; height: 40px;
            background: rgba(52,211,153,0.12);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .lv-info-title {
            font-size: 15px;
            font-weight: 700;
            color: #ecfdf5;
        }

        .lv-info-sub {
            font-size: 13px;
            color: rgba(167,243,208,0.6);
            margin-top: 2px;
            line-height: 1.5;
        }

        .lv-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
        }

        .lv-info-item {
            background: rgba(0,0,0,0.18);
            border: 1px solid rgba(52,211,153,0.10);
            border-radius: 14px;
            padding: 16px;
        }

        .lv-info-item-title {
            font-size: 13px;
            font-weight: 700;
            color: #a7f3d0;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .lv-info-item-body {
            font-size: 12px;
            color: rgba(167,243,208,0.55);
            line-height: 1.6;
        }

        @media (max-width: 600px) {
            .lv-heading { font-size: 16px; }
            .lv-card    { padding: 16px; }
            .lv-table th,
            .lv-table td { padding: 10px 12px; }
        }
    </style>

    <div class="lv-root">
        <div class="lv-inner">

            {{-- Badge --}}
            <div>
                <span class="lv-badge">
                    <span class="lv-badge-dot"></span>
                    Riwayat Cuti & Izin
                </span>
            </div>

            {{-- Alert --}}
            @if (session('status'))
                <div class="lv-alert">{{ session('status') }}</div>
            @endif

            {{-- Main Card --}}
            <div class="lv-card">

                {{-- Top Row --}}
                <div class="lv-toprow">
                    <p class="lv-heading">Riwayat Pengajuan</p>
                    <a href="{{ route('karyawan.leaves.create') }}" class="lv-btn-new">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Ajukan Baru
                    </a>
                </div>

                <div class="lv-divider"></div>

                {{-- Table --}}
                <div class="lv-table-wrap">
                    <table class="lv-table">
                        <thead>
                            <tr>
                                <th>Jenis</th>
                                <th>Tanggal</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th>Catatan Atasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leaves as $leave)
                                <tr>
                                    <td>
                                        <span class="lv-type lv-type-{{ $leave->type }}">
                                            {{ ucfirst($leave->type) }}
                                        </span>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        {{ \Carbon\Carbon::parse($leave->start_date)->format('d/m/Y') }}
                                        @if($leave->start_date !== $leave->end_date)
                                            <span style="opacity:0.4;margin:0 4px;">–</span>
                                            {{ \Carbon\Carbon::parse($leave->end_date)->format('d/m/Y') }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($leave->proof_document)
                                            <a href="{{ asset('storage/' . $leave->proof_document) }}" target="_blank" class="lv-link">
                                                Lihat
                                            </a>
                                        @else
                                            <span class="lv-none">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($leave->status === 'pending')
                                            <span class="lv-status lv-status-pending">
                                                <span class="lv-status-dot"></span> Pending
                                            </span>
                                        @elseif($leave->status === 'approved')
                                            <span class="lv-status lv-status-approved">
                                                <span class="lv-status-dot"></span> Disetujui
                                            </span>
                                        @else
                                            <span class="lv-status lv-status-rejected">
                                                <span class="lv-status-dot"></span> Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="lv-notes">{{ $leave->approver_notes ?? '—' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr class="lv-empty">
                                    <td colspan="5">
                                        <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
                                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="rgba(52,211,153,0.25)" stroke-width="1.5">
                                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                                <rect x="9" y="3" width="6" height="4" rx="1"/>
                                                <line x1="9" y1="12" x2="15" y2="12"/>
                                                <line x1="9" y1="16" x2="13" y2="16"/>
                                            </svg>
                                            Belum ada riwayat pengajuan.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="lv-pagination">
                    {{ $leaves->links() }}
                </div>

            </div>

            {{-- Info Card --}}
            <div class="lv-info-card">
                <div class="lv-info-header">
                    <div class="lv-info-icon-wrap">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div>
                        <p class="lv-info-title">Informasi Pengajuan Cuti & Izin</p>
                        <p class="lv-info-sub">Panduan untuk membantu proses pengajuan cuti dan izin Anda.</p>
                    </div>
                </div>

                <div class="lv-divider" style="margin:0 0 16px;"></div>

                <div class="lv-info-grid">
                    <div class="lv-info-item">
                        <p class="lv-info-item-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            Cuti Tahunan
                        </p>
                        <p class="lv-info-item-body">Berhak didapat setelah memenuhi masa kerja. Manfaatkan untuk beristirahat dan menyegarkan diri.</p>
                    </div>
                    <div class="lv-info-item">
                        <p class="lv-info-item-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                            Izin Sakit
                        </p>
                        <p class="lv-info-item-body">Kesehatan adalah prioritas. Izin sakit lebih dari 1 hari wajib disertai surat keterangan dokter.</p>
                    </div>
                    <div class="lv-info-item">
                        <p class="lv-info-item-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            Izin Khusus
                        </p>
                        <p class="lv-info-item-body">Tersedia untuk peristiwa penting (pernikahan, duka). Lampirkan dokumen pendukung yang relevan.</p>
                    </div>
                    <div class="lv-info-item">
                        <p class="lv-info-item-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Proses Pengajuan
                        </p>
                        <p class="lv-info-item-body">Semua pengajuan diproses atasan. Pantau status dan catatan tanggapan di tabel riwayat di atas.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>