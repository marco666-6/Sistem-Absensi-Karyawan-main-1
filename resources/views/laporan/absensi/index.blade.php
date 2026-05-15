<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-3">
                <x-heroicon-s-calendar-days class="w-5 h-5" style="color:#6ee7b7"/>
                <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Laporan Absensi</span>
                <span style="color:rgba(167,243,208,0.4); font-size:13px;">/ {{ \Carbon\Carbon::createFromDate($tahun, $bulan)->translatedFormat('F Y') }}</span>
            </div>
        </div>
    </x-slot>
 
    <style>
        :root {
            --bg-base:     #071c10;
            --bg-surface:  #0d2b1a;
            --bg-raised:   #122e1d;
            --bg-hover:    #163522;
            --bg-input:    #091508;
            --border:      rgba(110,231,183,0.10);
            --border-md:   rgba(110,231,183,0.18);
            --border-act:  rgba(110,231,183,0.40);
            --green-bright:#6ee7b7;
            --green-mid:   #34d399;
            --green-muted: rgba(167,243,208,0.55);
            --green-faint: rgba(167,243,208,0.20);
            --green-ghost: rgba(167,243,208,0.08);
            --text-primary:#e8fff5;
            --text-sec:    rgba(167,243,208,0.65);
            --text-faint:  rgba(167,243,208,0.30);
            --red:         #f87171;
            --red-bg:      rgba(248,113,113,0.10);
            --red-border:  rgba(248,113,113,0.22);
            --orange:      #fb923c;
            --radius-sm:   6px;
            --radius-md:   10px;
            --radius-lg:   14px;
        }
 
        * { box-sizing: border-box; }
 
        .ar-wrap {
            padding: 28px 24px;
            min-height: 100vh;
        }
 
        /* ── Stats row ── */
        .ar-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        @media(max-width:700px){ .ar-stats{ grid-template-columns: repeat(2,1fr); } }
 
        .ar-stat {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
        }
        .ar-stat::before {
            content:'';
            position:absolute; top:0; left:0; right:0; height:2px;
        }
        .ar-stat.s-total::before  { background: var(--green-bright); }
        .ar-stat.s-hadir::before  { background: var(--green-mid); }
        .ar-stat.s-alpha::before  { background: var(--red); }
        .ar-stat.s-telat::before  { background: var(--orange); }
 
        .ar-stat-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-faint);
            margin-bottom: 10px;
        }
        .ar-stat-value {
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.02em;
        }
        .ar-stat-sub {
            font-size: 11px;
            color: var(--text-faint);
            margin-top: 6px;
        }
 
        /* ── Main panel ── */
        .ar-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
 
        /* ── Panel toolbar ── */
        .ar-toolbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .ar-filter-group { display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap; }
        .ar-field-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-faint);
            margin-bottom: 5px;
        }
        .ar-select, .ar-input {
            background: var(--bg-input);
            border: 1px solid var(--border-md);
            border-radius: var(--radius-sm);
            color: var(--text-primary);
            font-size: 13px;
            padding: 7px 11px;
            appearance: none;
            outline: none;
            transition: border-color .15s;
        }
        .ar-select:focus, .ar-input:focus { border-color: var(--border-act); }
        .ar-select option { background: #0d2b1a; }
        .ar-input { width: 82px; }
        .ar-btn {
            background: rgba(110,231,183,0.10);
            border: 1px solid var(--border-md);
            border-radius: var(--radius-sm);
            color: var(--green-bright);
            font-size: 13px;
            font-weight: 600;
            padding: 7px 18px;
            cursor: pointer;
            transition: background .15s, border-color .15s;
            white-space: nowrap;
        }
        .ar-btn:hover {
            background: rgba(110,231,183,0.18);
            border-color: var(--border-act);
        }
 
        /* ── Legend ── */
        .ar-legend {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            padding: 12px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .ar-legend-item {
            display: flex; align-items: center; gap: 6px;
            font-size: 11px; color: var(--text-sec);
        }
        .ar-dot {
            width: 8px; height: 8px; border-radius: 3px; flex-shrink: 0;
        }
        .ar-jam {
            margin-left: auto;
            font-size: 11px;
            color: var(--text-faint);
            white-space: nowrap;
        }
        .ar-jam strong { color: var(--green-bright); font-weight: 600; }
 
        /* ── Table scroll wrapper ── */
        .ar-table-wrap { overflow-x: auto; }
 
        /* ── Table ── */
        .ar-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
 
        .ar-table th {
            padding: 10px 5px;
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-faint);
            background: var(--bg-raised);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 1;
        }
        .ar-table th.th-name {
            text-align: left;
            padding-left: 20px;
            min-width: 200px;
            position: sticky;
            left: 0;
            z-index: 3;
            border-right: 1px solid var(--border);
        }
        .ar-table th.th-wkd { color: rgba(167,243,208,0.15); background: #0a2214; }
        .ar-table th.th-sum { min-width: 50px; }
 
        .ar-table td {
            padding: 9px 5px;
            text-align: center;
            border-bottom: 1px solid var(--border);
            color: var(--text-sec);
            vertical-align: middle;
            transition: background .1s;
        }
        .ar-table td.td-name {
            text-align: left;
            padding-left: 16px;
            padding-right: 16px;
            color: var(--text-primary);
            font-weight: 500;
            font-size: 13px;
            position: sticky;
            left: 0;
            z-index: 2;
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            white-space: nowrap;
        }
        .ar-table tr:hover td { background: var(--bg-hover); }
        .ar-table tr:hover td.td-name { background: var(--bg-hover); }
        .ar-table tr:last-child td { border-bottom: none; }
 
        /* ── Avatar ── */
        .ar-avatar {
            width: 26px; height: 26px;
            border-radius: 50%;
            background: rgba(110,231,183,0.10);
            border: 1px solid var(--border-md);
            color: var(--green-bright);
            font-size: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            vertical-align: middle;
            margin-right: 8px;
        }
 
        /* ── Cell types ── */
        .c-hadir {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            color: var(--green-bright);
            background: rgba(110,231,183,0.08);
            border-radius: 4px;
            padding: 2px 4px;
            min-width: 36px;
        }
        .c-telat {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            color: var(--red);
            background: var(--red-bg);
            border: 1px solid var(--red-border);
            border-radius: 4px;
            padding: 2px 4px;
            min-width: 36px;
        }
        .c-alpha { color: var(--text-faint); font-size: 14px; }
        .c-libur {
            display: inline-block;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--text-faint);
            background: var(--green-ghost);
            border-radius: 3px;
            padding: 2px 5px;
        }
 
        /* ── Summary cells ── */
        .c-sum-h {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px; height: 30px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 12px;
            color: var(--green-bright);
            background: rgba(110,231,183,0.10);
            border: 1px solid rgba(110,231,183,0.18);
        }
        .c-sum-a-pos {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px; height: 30px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 12px;
            color: var(--red);
            background: var(--red-bg);
            border: 1px solid var(--red-border);
        }
        .c-sum-a-zero {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px; height: 30px;
            border-radius: 50%;
            font-weight: 600;
            font-size: 12px;
            color: var(--text-faint);
        }
 
        /* ── Summary header cols ── */
        .th-h { color: var(--green-bright) !important; }
        .th-a { color: var(--red) !important; }
 
        /* ── Footer ── */
        .ar-footer {
            padding: 14px 24px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: var(--text-faint);
            background: var(--bg-raised);
        }
    </style>
 
    @php
        $totalHadir    = 0;
        $totalAlpha    = 0;
        $totalTerlambat = 0;
        $daysInMonthG  = \Carbon\Carbon::createFromDate($tahun, $bulan)->daysInMonth;
        foreach ($karyawan as $user) {
            foreach ($user->attendances as $att) {
                $totalHadir++;
                if (\Carbon\Carbon::parse($att->check_in_time)->gt(\Carbon\Carbon::parse($jamMasukSetting))) {
                    $totalTerlambat++;
                }
            }
            for ($d = 1; $d <= $daysInMonthG; $d++) {
                $cd = \Carbon\Carbon::createFromDate($tahun, $bulan, $d);
                if (!$cd->isWeekend() && !$user->attendances->firstWhere('attendance_date', $cd->toDateString())) {
                    $totalAlpha++;
                }
            }
        }
        $daysInMonth = $daysInMonthG;
    @endphp
 
    <div class="ar-wrap">
 
        {{-- ── Stat cards ── --}}
        <div class="ar-stats">
            <div class="ar-stat s-total">
                <div class="ar-stat-label">Karyawan</div>
                <div class="ar-stat-value" style="color:var(--text-primary)">{{ $karyawan->count() }}</div>
                <div class="ar-stat-sub">terdaftar</div>
            </div>
            <div class="ar-stat s-hadir">
                <div class="ar-stat-label">Kehadiran</div>
                <div class="ar-stat-value" style="color:#6ee7b7">{{ $totalHadir }}</div>
                <div class="ar-stat-sub">hari hadir</div>
            </div>
            <div class="ar-stat s-alpha">
                <div class="ar-stat-label">Alpha</div>
                <div class="ar-stat-value" style="color:#f87171">{{ $totalAlpha }}</div>
                <div class="ar-stat-sub">hari tidak hadir</div>
            </div>
            <div class="ar-stat s-telat">
                <div class="ar-stat-label">Terlambat</div>
                <div class="ar-stat-value" style="color:#fb923c">{{ $totalTerlambat }}</div>
                <div class="ar-stat-sub">kali keterlambatan</div>
            </div>
        </div>
 
        {{-- ── Main panel ── --}}
        <div class="ar-panel">
 
            {{-- Toolbar --}}
            <div class="ar-toolbar">
                <form method="GET" action="{{ route('laporan.absensi.index') }}" class="ar-filter-group">
                    <div>
                        <div class="ar-field-label">Bulan</div>
                        <select name="bulan" class="ar-select">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $m == $bulan ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <div class="ar-field-label">Tahun</div>
                        <input type="number" name="tahun" value="{{ $tahun }}" class="ar-input">
                    </div>
                    <button type="submit" class="ar-btn">Tampilkan</button>
                </form>
                <div style="font-size:12px; color:var(--text-faint);">
                    Periode: <strong style="color:var(--green-bright); font-weight:600;">
                        {{ \Carbon\Carbon::createFromDate($tahun, $bulan)->translatedFormat('F Y') }}
                    </strong>
                </div>
            </div>
 
            {{-- Legend --}}
            <div class="ar-legend">
                <div class="ar-legend-item">
                    <span class="ar-dot" style="background:rgba(110,231,183,0.5)"></span>
                    Hadir tepat waktu
                </div>
                <div class="ar-legend-item">
                    <span class="ar-dot" style="background:rgba(248,113,113,0.5)"></span>
                    Terlambat
                </div>
                <div class="ar-legend-item">
                    <span class="ar-dot" style="background:rgba(167,243,208,0.08); border:1px solid rgba(167,243,208,0.15)"></span>
                    Libur
                </div>
                <div class="ar-legend-item">
                    <span style="font-size:14px; color:rgba(167,243,208,0.25); line-height:1;">—</span>
                    Alpha
                </div>
                <div class="ar-jam">
                    Jam masuk: <strong>{{ \Carbon\Carbon::parse($jamMasukSetting)->format('H:i') }}</strong>
                </div>
            </div>
 
            {{-- Table --}}
            <div class="ar-table-wrap">
                <table class="ar-table">
                    <thead>
                        <tr>
                            <th class="th-name">Nama Karyawan</th>
                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                @php
                                    $dd  = \Carbon\Carbon::createFromDate($tahun, $bulan, $day);
                                    $wkd = $dd->isWeekend();
                                @endphp
                                <th class="{{ $wkd ? 'th-wkd' : '' }}" title="{{ $dd->translatedFormat('l, d F Y') }}">
                                    <div>{{ $day }}</div>
                                    <div style="font-size:9px; opacity:.6; font-weight:500; margin-top:2px;">
                                        {{ $dd->format('D') }}
                                    </div>
                                </th>
                            @endfor
                            <th class="th-sum th-h">H</th>
                            <th class="th-sum th-a">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($karyawan as $user)
                            <tr>
                                <td class="td-name">
                                    <span class="ar-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    {{ $user->name }}
                                </td>
                                @php $hadirCount = 0; $alphaCount = 0; @endphp
                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                    @php
                                        $curr    = \Carbon\Carbon::createFromDate($tahun, $bulan, $day);
                                        $att     = $user->attendances->firstWhere('attendance_date', $curr->toDateString());
                                        $isWkd   = $curr->isWeekend();
                                        $isTelat = $att && \Carbon\Carbon::parse($att->check_in_time)->gt(\Carbon\Carbon::parse($jamMasukSetting));
                                    @endphp
                                    <td @if($isWkd) style="background:rgba(167,243,208,0.03)" @endif>
                                        @if ($att)
                                            <span class="{{ $isTelat ? 'c-telat' : 'c-hadir' }}">
                                                {{ \Carbon\Carbon::parse($att->check_in_time)->format('H:i') }}
                                            </span>
                                            @php $hadirCount++; @endphp
                                        @elseif($isWkd)
                                            <span class="c-libur">LIB</span>
                                        @else
                                            <span class="c-alpha">—</span>
                                            @php $alphaCount++; @endphp
                                        @endif
                                    </td>
                                @endfor
                                <td><span class="c-sum-h">{{ $hadirCount }}</span></td>
                                <td>
                                    @if($alphaCount > 0)
                                        <span class="c-sum-a-pos">{{ $alphaCount }}</span>
                                    @else
                                        <span class="c-sum-a-zero">0</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
 
            {{-- Footer --}}
            <div class="ar-footer">
                <span>{{ $karyawan->count() }} karyawan &bull; {{ $daysInMonth }} hari dalam bulan ini</span>
                <span>{{ \Carbon\Carbon::createFromDate($tahun, $bulan)->translatedFormat('F Y') }}</span>
            </div>
        </div>
 
    </div>
</x-app-layout>