<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-3">
                <x-heroicon-s-currency-dollar class="w-5 h-5" style="color:#6ee7b7"/>
                <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Penggajian</span>
                <span style="color:rgba(167,243,208,0.4); font-size:13px;">/ {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</span>
            </div>
        </div>
    </x-slot>
 
    <style>
        :root {
            --bg-base:    #071c10;
            --bg-surface: #0d2b1a;
            --bg-raised:  #122e1d;
            --bg-hover:   #163522;
            --bg-input:   #091508;
            --border:     rgba(110,231,183,0.10);
            --border-md:  rgba(110,231,183,0.18);
            --border-act: rgba(110,231,183,0.40);
            --green-bright:#6ee7b7;
            --text-primary:#e8fff5;
            --text-sec:   rgba(167,243,208,0.65);
            --text-faint: rgba(167,243,208,0.30);
            --red:        #f87171;
            --red-bg:     rgba(248,113,113,0.10);
            --amber:      #fbbf24;
            --amber-bg:   rgba(251,191,36,0.10);
            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  14px;
        }
        * { box-sizing: border-box; }
 
        .py-wrap { padding: 28px 24px; }
 
        /* ── Stat cards ── */
        .py-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        @media(max-width:700px){ .py-stats{ grid-template-columns: repeat(2,1fr); } }
 
        .py-stat {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
        }
        .py-stat::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
        }
        .py-stat.s-total::before  { background: var(--green-bright); }
        .py-stat.s-pokok::before  { background: #34d399; }
        .py-stat.s-lembur::before { background: var(--amber); }
        .py-stat.s-gaji::before   { background: #60a5fa; }
 
        .py-stat-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--text-faint); margin-bottom: 10px;
        }
        .py-stat-value { font-size: 20px; font-weight: 700; line-height: 1.2; letter-spacing: -0.01em; }
        .py-stat-sub   { font-size: 11px; color: var(--text-faint); margin-top: 5px; }
 
        /* ── Main panel ── */
        .py-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
 
        /* ── Toolbar ── */
        .py-toolbar {
            display: flex; align-items: flex-end; justify-content: space-between;
            flex-wrap: wrap; gap: 16px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .py-filter-group { display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap; }
        .py-field-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.09em;
            text-transform: uppercase; color: var(--text-faint); margin-bottom: 5px;
        }
        .py-select, .py-input {
            background: var(--bg-input); border: 1px solid var(--border-md);
            border-radius: var(--radius-sm); color: var(--text-primary);
            font-size: 13px; padding: 7px 11px; appearance: none; outline: none;
            transition: border-color .15s;
        }
        .py-select:focus, .py-input:focus { border-color: var(--border-act); }
        .py-select option { background: #0d2b1a; }
        .py-input { width: 82px; }
        .py-btn {
            background: rgba(110,231,183,0.10); border: 1px solid var(--border-md);
            border-radius: var(--radius-sm); color: var(--green-bright);
            font-size: 13px; font-weight: 600; padding: 7px 18px;
            cursor: pointer; transition: background .15s, border-color .15s;
        }
        .py-btn:hover { background: rgba(110,231,183,0.18); border-color: var(--border-act); }
 
        .py-period {
            font-size: 12px; color: var(--text-faint);
        }
        .py-period strong { color: var(--green-bright); font-weight: 600; }
 
        /* ── Table ── */
        .py-table-wrap { overflow-x: auto; }
        .py-table { width: 100%; border-collapse: collapse; font-size: 13px; }
 
        .py-table th {
            padding: 11px 20px; text-align: left;
            font-size: 10px; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--text-faint);
            background: var(--bg-raised); border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .py-table th.th-right { text-align: right; }
        .py-table th.th-center { text-align: center; }
 
        .py-table td {
            padding: 14px 20px; border-bottom: 1px solid var(--border);
            color: var(--text-sec); vertical-align: middle;
        }
        .py-table tr:last-child td { border-bottom: none; }
        .py-table tr:hover td { background: var(--bg-hover); }
        .py-table td.td-right  { text-align: right; }
        .py-table td.td-center { text-align: center; }
 
        /* ── Name cell ── */
        .py-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(110,231,183,0.10); border: 1px solid var(--border-md);
            color: var(--green-bright); font-size: 12px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .py-name { font-size: 13px; font-weight: 600; color: var(--text-primary); }
        .py-name-sub { font-size: 11px; color: var(--text-faint); margin-top: 2px; }
 
        /* ── Badges in detail sub-row ── */
        .py-badge {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 10px; font-weight: 600; letter-spacing: 0.04em;
            border-radius: 4px; padding: 2px 7px;
        }
        .py-badge-green { background: rgba(110,231,183,0.10); color: var(--green-bright); }
        .py-badge-amber { background: var(--amber-bg); color: var(--amber); }
 
        /* ── Money values ── */
        .py-money { font-size: 13px; color: var(--text-sec); font-variant-numeric: tabular-nums; }
        .py-money-lembur { color: var(--amber); }
        .py-money-total  {
            font-size: 14px; font-weight: 700;
            color: var(--green-bright); font-variant-numeric: tabular-nums;
        }
        .py-money-prefix { font-size: 10px; font-weight: 500; opacity: .6; margin-right: 2px; }
 
        /* ── Print button ── */
        .py-print-btn {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(110,231,183,0.08); border: 1px solid var(--border-md);
            border-radius: var(--radius-sm); color: var(--green-bright);
            font-size: 12px; font-weight: 600; padding: 6px 14px;
            text-decoration: none; transition: background .15s, border-color .15s;
            white-space: nowrap;
        }
        .py-print-btn:hover { background: rgba(110,231,183,0.16); border-color: var(--border-act); }
        .py-print-icon { width: 14px; height: 14px; flex-shrink: 0; }
 
        /* ── Empty state ── */
        .py-empty {
            text-align: center; padding: 60px 20px;
            color: var(--text-faint); font-size: 13px;
        }
        .py-empty-icon { font-size: 32px; margin-bottom: 12px; opacity: .4; }
 
        /* ── Footer ── */
        .py-footer {
            padding: 14px 24px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            font-size: 11px; color: var(--text-faint);
            background: var(--bg-raised);
        }
        .py-footer strong { color: var(--green-bright); font-weight: 600; }
    </style>
 
    @php
        $totalKaryawan  = count($payrollData);
        $totalPokok     = collect($payrollData)->sum('gaji_pokok');
        $totalLembur    = collect($payrollData)->sum('upah_lembur');
        $totalGaji      = collect($payrollData)->sum('gaji_total');
    @endphp
 
    <div class="py-wrap">
 
        {{-- ── Stat cards ── --}}
        <div class="py-stats">
            <div class="py-stat s-total">
                <div class="py-stat-label">Karyawan</div>
                <div class="py-stat-value" style="color:var(--text-primary)">{{ $totalKaryawan }}</div>
                <div class="py-stat-sub">diproses bulan ini</div>
            </div>
            <div class="py-stat s-pokok">
                <div class="py-stat-label">Total Gaji Pokok</div>
                <div class="py-stat-value" style="color:#6ee7b7">
                    <span style="font-size:11px;opacity:.6">Rp</span> {{ number_format($totalPokok, 0, ',', '.') }}
                </div>
                <div class="py-stat-sub">agregat gaji pokok</div>
            </div>
            <div class="py-stat s-lembur">
                <div class="py-stat-label">Total Upah Lembur</div>
                <div class="py-stat-value" style="color:#fbbf24">
                    <span style="font-size:11px;opacity:.6">Rp</span> {{ number_format($totalLembur, 0, ',', '.') }}
                </div>
                <div class="py-stat-sub">dari lembur disetujui</div>
            </div>
            <div class="py-stat s-gaji">
                <div class="py-stat-label">Total Penggajian</div>
                <div class="py-stat-value" style="color:#60a5fa">
                    <span style="font-size:11px;opacity:.6">Rp</span> {{ number_format($totalGaji, 0, ',', '.') }}
                </div>
                <div class="py-stat-sub">yang harus dibayarkan</div>
            </div>
        </div>
 
        {{-- ── Main panel ── --}}
        <div class="py-panel">
 
            {{-- Toolbar --}}
            <div class="py-toolbar">
                <form method="GET" action="{{ route('admin.payroll.index') }}" class="py-filter-group">
                    <div>
                        <div class="py-field-label">Bulan</div>
                        <select name="bulan" class="py-select">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $m == $bulan ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <div class="py-field-label">Tahun</div>
                        <input type="number" name="tahun" value="{{ $tahun }}" class="py-input">
                    </div>
                    <button type="submit" class="py-btn">Tampilkan</button>
                </form>
                <div class="py-period">
                    Periode: <strong>{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</strong>
                </div>
            </div>
 
            {{-- Table --}}
            <div class="py-table-wrap">
                <table class="py-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th class="th-right">Gaji Pokok</th>
                            <th class="th-right">Upah Lembur</th>
                            <th class="th-right">Total Gaji</th>
                            <th class="th-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payrollData as $data)
                            <tr>
                                {{-- Name + detail badges --}}
                                <td>
                                    <div style="display:flex; align-items:center; gap:12px;">
                                        <div class="py-avatar">{{ strtoupper(substr($data['user']->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="py-name">{{ $data['user']->name }}</div>
                                            <div style="display:flex; gap:6px; margin-top:5px; flex-wrap:wrap;">
                                                <span class="py-badge py-badge-green">
                                                    ✓ {{ $data['total_kehadiran'] }} hari hadir
                                                </span>
                                                @if($data['total_jam_lembur'] > 0)
                                                    <span class="py-badge py-badge-amber">
                                                        + {{ $data['total_jam_lembur'] }} jam lembur
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
 
                                {{-- Gaji Pokok --}}
                                <td class="td-right">
                                    <div class="py-money">
                                        <span class="py-money-prefix">Rp</span>{{ number_format($data['gaji_pokok'], 0, ',', '.') }}
                                    </div>
                                </td>
 
                                {{-- Upah Lembur --}}
                                <td class="td-right">
                                    <div class="py-money {{ $data['upah_lembur'] > 0 ? 'py-money-lembur' : '' }}">
                                        <span class="py-money-prefix">Rp</span>{{ number_format($data['upah_lembur'], 0, ',', '.') }}
                                    </div>
                                </td>
 
                                {{-- Total --}}
                                <td class="td-right">
                                    <div class="py-money-total">
                                        <span class="py-money-prefix">Rp</span>{{ number_format($data['gaji_total'], 0, ',', '.') }}
                                    </div>
                                </td>
 
                                {{-- Aksi --}}
                                <td class="td-center">
                                    <a href="{{ route('admin.payroll.payslip', ['user' => $data['user']->id, 'bulan' => $bulan, 'tahun' => $tahun]) }}"
                                       class="py-print-btn">
                                        <svg class="py-print-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                        Cetak Slip
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="py-empty">
                                        <div class="py-empty-icon">📄</div>
                                        <div>Tidak ada data penggajian untuk periode ini.</div>
                                        <div style="margin-top:4px; font-size:11px;">Pastikan data absensi sudah tersedia untuk bulan yang dipilih.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
 
            {{-- Footer --}}
            <div class="py-footer">
                <span>{{ $totalKaryawan }} karyawan &bull; Periode {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</span>
                <span>Total: <strong>Rp {{ number_format($totalGaji, 0, ',', '.') }}</strong></span>
            </div>
        </div>
 
    </div>
</x-app-layout>