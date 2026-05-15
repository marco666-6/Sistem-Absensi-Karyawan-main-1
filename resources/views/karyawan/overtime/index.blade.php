<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight">
            {{ __('Riwayat Pengajuan Lembur') }}
        </h2>
    </x-slot>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        .ot-root {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(145deg, #0a2e1a 0%, #0f3d24 40%, #0a2e1a 100%);
            min-height: 100vh;
            padding: 32px 16px;
        }

        .ot-inner {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Badge */
        .ot-badge {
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

        .ot-badge-dot {
            width: 6px; height: 6px;
            background: #34d399;
            border-radius: 50%;
            animation: ot-pulse 1.8s ease-in-out infinite;
        }

        @keyframes ot-pulse {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:0.4; transform:scale(0.65); }
        }

        /* Alert */
        .ot-alert {
            background: rgba(52,211,153,0.10);
            border: 1px solid rgba(52,211,153,0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #a7f3d0;
        }

        /* Info banner */
        .ot-banner {
            background: rgba(251,191,36,0.07);
            border: 1px solid rgba(251,191,36,0.22);
            border-radius: 16px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .ot-banner-icon {
            width: 36px; height: 36px;
            background: rgba(251,191,36,0.12);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .ot-banner-title {
            font-size: 13px;
            font-weight: 700;
            color: #fde68a;
            margin-bottom: 4px;
        }

        .ot-banner-body {
            font-size: 12px;
            color: rgba(253,230,138,0.65);
            line-height: 1.6;
        }

        /* Card */
        .ot-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(52,211,153,0.18);
            border-radius: 22px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .ot-card::before {
            content:'';
            position:absolute;
            top:-70px; right:-70px;
            width:200px; height:200px;
            background: radial-gradient(circle, rgba(52,211,153,0.07) 0%, transparent 70%);
            border-radius:50%;
            pointer-events:none;
        }

        .ot-toprow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .ot-heading {
            font-size: 18px;
            font-weight: 800;
            color: #ecfdf5;
            letter-spacing: -0.3px;
        }

        .ot-btn-new {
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

        .ot-btn-new:hover  { opacity: 0.9; }
        .ot-btn-new:active { transform: scale(0.97); }

        .ot-divider {
            height: 1px;
            background: rgba(52,211,153,0.15);
            margin-bottom: 20px;
        }

        /* Table */
        .ot-table-wrap {
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid rgba(52,211,153,0.14);
        }

        table.ot-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .ot-table thead tr {
            background: rgba(52,211,153,0.08);
        }

        .ot-table th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #6ee7b7;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .ot-table td {
            padding: 13px 16px;
            color: #d1fae5;
            border-top: 1px solid rgba(52,211,153,0.10);
            vertical-align: middle;
        }

        .ot-table tbody tr:hover {
            background: rgba(52,211,153,0.04);
        }

        .ot-empty td {
            text-align: center;
            padding: 40px 16px;
            color: rgba(167,243,208,0.4);
            font-size: 14px;
        }

        /* Time display */
        .ot-time-row {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .ot-time-sep {
            color: rgba(167,243,208,0.3);
            font-size: 11px;
        }

        .ot-duration {
            font-size: 11px;
            color: rgba(167,243,208,0.45);
            margin-top: 3px;
        }

        /* Status badge */
        .ot-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .ot-status-dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }

        .ot-status-pending  { background: rgba(251,191,36,0.15); color: #fde68a; }
        .ot-status-pending  .ot-status-dot { background: #fbbf24; }

        .ot-status-approved { background: rgba(52,211,153,0.15); color: #6ee7b7; }
        .ot-status-approved .ot-status-dot { background: #34d399; }

        .ot-status-rejected { background: rgba(239,68,68,0.15); color: #fca5a5; }
        .ot-status-rejected .ot-status-dot { background: #f87171; }

        /* Reason & notes */
        .ot-reason {
            font-size: 12px;
            color: rgba(209,250,229,0.75);
            max-width: 180px;
            line-height: 1.5;
        }

        .ot-notes {
            font-size: 12px;
            color: rgba(209,250,229,0.55);
            max-width: 160px;
            line-height: 1.5;
        }

        .ot-none {
            color: rgba(167,243,208,0.25);
        }

        /* Pagination */
        .ot-pagination {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        @media (max-width: 640px) {
            .ot-card    { padding: 16px; }
            .ot-table th,
            .ot-table td { padding: 10px 12px; }
            .ot-reason,
            .ot-notes   { max-width: 120px; }
        }
    </style>

    <div class="ot-root">
        <div class="ot-inner">

            {{-- Badge --}}
            <div>
                <span class="ot-badge">
                    <span class="ot-badge-dot"></span>
                    Riwayat Lembur
                </span>
            </div>

            {{-- Info Banner --}}
            <div class="ot-banner">
                <div class="ot-banner-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
                <div>
                    <p class="ot-banner-title">Panduan Pengajuan Lembur</p>
                    <p class="ot-banner-body">
                        Pastikan pengajuan dilakukan pada waktu istirahat yang telah ditentukan. Lembur hanya disetujui untuk keperluan mendesak dengan alasan yang jelas dan detail.
                    </p>
                </div>
            </div>

            {{-- Alert --}}
            @if (session('status'))
                <div class="ot-alert">{{ session('status') }}</div>
            @endif

            {{-- Main Card --}}
            <div class="ot-card">

                <div class="ot-toprow">
                    <p class="ot-heading">Riwayat Pengajuan</p>
                    <a href="{{ route('karyawan.overtime.create') }}" class="ot-btn-new">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Ajukan Lembur Baru
                    </a>
                </div>

                <div class="ot-divider"></div>

                <div class="ot-table-wrap">
                    <table class="ot-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Catatan Atasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($overtimes as $overtime)
                                <tr>
                                    <td style="white-space:nowrap;">
                                        {{ \Carbon\Carbon::parse($overtime->overtime_date)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <div class="ot-time-row">
                                            <span>{{ \Carbon\Carbon::parse($overtime->start_time)->format('H:i') }}</span>
                                            <span class="ot-time-sep">→</span>
                                            <span>{{ \Carbon\Carbon::parse($overtime->end_time)->format('H:i') }}</span>
                                        </div>
                                        @php
                                            $start = \Carbon\Carbon::parse($overtime->start_time);
                                            $end   = \Carbon\Carbon::parse($overtime->end_time);
                                            $diff  = $start->diffInMinutes($end);
                                            $h = intdiv($diff, 60);
                                            $m = $diff % 60;
                                        @endphp
                                        <div class="ot-duration">
                                            {{ $h }}j{{ $m > 0 ? ' '.$m.'m' : '' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="ot-reason">{{ $overtime->reason }}</span>
                                    </td>
                                    <td>
                                        @if($overtime->status === 'pending')
                                            <span class="ot-status ot-status-pending">
                                                <span class="ot-status-dot"></span> Pending
                                            </span>
                                        @elseif($overtime->status === 'approved')
                                            <span class="ot-status ot-status-approved">
                                                <span class="ot-status-dot"></span> Disetujui
                                            </span>
                                        @else
                                            <span class="ot-status ot-status-rejected">
                                                <span class="ot-status-dot"></span> Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="ot-notes">
                                            {{ $overtime->approver_notes ?? '' }}
                                            @if(!$overtime->approver_notes)
                                                <span class="ot-none">—</span>
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr class="ot-empty">
                                    <td colspan="5">
                                        <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
                                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="rgba(52,211,153,0.25)" stroke-width="1.5">
                                                <circle cx="12" cy="12" r="10"/>
                                                <polyline points="12 6 12 12 16 14"/>
                                            </svg>
                                            Belum ada riwayat pengajuan lembur.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="ot-pagination">
                    {{ $overtimes->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>