
Salin

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-3">
                <x-heroicon-s-users class="w-5 h-5" style="color:#6ee7b7"/>
                <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Manajemen User</span>
                <span style="color:rgba(167,243,208,0.4); font-size:13px;">/ Karyawan & Atasan</span>
            </div>
        </div>
    </x-slot>
 
    <style>
        :root {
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
            --amber:      #fbbf24;
            --blue:       #60a5fa;
            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  14px;
        }
        * { box-sizing: border-box; }
        .um-wrap { padding: 28px 24px; }
 
        /* ── Stat cards ── */
        .um-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        @media(max-width:600px){ .um-stats{ grid-template-columns: 1fr 1fr; } }
        .um-stat {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            position: relative; overflow: hidden;
        }
        .um-stat::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
        }
        .um-stat.s-all::before      { background: var(--green-bright); }
        .um-stat.s-karyawan::before { background: #34d399; }
        .um-stat.s-atasan::before   { background: var(--blue); }
 
        .um-stat-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--text-faint); margin-bottom: 10px;
        }
        .um-stat-value { font-size: 32px; font-weight: 700; line-height: 1; letter-spacing: -0.02em; }
        .um-stat-sub   { font-size: 11px; color: var(--text-faint); margin-top: 6px; }
 
        /* ── Panel ── */
        .um-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
 
        /* ── Toolbar ── */
        .um-toolbar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .um-toolbar-title {
            font-size: 13px; font-weight: 600; color: var(--text-sec);
        }
        .um-add-btn {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(110,231,183,0.12);
            border: 1px solid var(--border-md);
            border-radius: var(--radius-sm);
            color: var(--green-bright);
            font-size: 13px; font-weight: 600;
            padding: 8px 18px; text-decoration: none;
            transition: background .15s, border-color .15s;
        }
        .um-add-btn:hover { background: rgba(110,231,183,0.20); border-color: var(--border-act); }
        .um-add-icon { width: 15px; height: 15px; flex-shrink: 0; }
 
        /* ── Flash message ── */
        .um-flash {
            margin: 16px 24px 0;
            display: flex; align-items: center; gap: 10px;
            padding: 11px 16px;
            background: rgba(110,231,183,0.08);
            border: 1px solid rgba(110,231,183,0.22);
            border-radius: var(--radius-sm);
            font-size: 13px; color: var(--green-bright);
        }
 
        /* ── Table ── */
        .um-table-wrap { overflow-x: auto; }
        .um-table { width: 100%; border-collapse: collapse; font-size: 13px; }
 
        .um-table th {
            padding: 11px 20px;
            font-size: 10px; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--text-faint);
            background: var(--bg-raised); border-bottom: 1px solid var(--border);
            white-space: nowrap; text-align: left;
        }
        .um-table th.th-right  { text-align: right; }
        .um-table th.th-center { text-align: center; }
 
        .um-table td {
            padding: 14px 20px; border-bottom: 1px solid var(--border);
            color: var(--text-sec); vertical-align: middle;
        }
        .um-table tr:last-child td { border-bottom: none; }
        .um-table tr:hover td { background: var(--bg-hover); }
        .um-table td.td-right  { text-align: right; }
        .um-table td.td-center { text-align: center; }
 
        /* ── Avatar ── */
        .um-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(110,231,183,0.10); border: 1px solid var(--border-md);
            color: var(--green-bright); font-size: 12px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .um-name     { font-size: 13px; font-weight: 600; color: var(--text-primary); }
        .um-email    { font-size: 11px; color: var(--text-faint); margin-top: 2px; }
 
        /* ── Role badge ── */
        .um-role {
            display: inline-block;
            font-size: 10px; font-weight: 700; letter-spacing: 0.05em;
            text-transform: uppercase; border-radius: 4px; padding: 3px 9px;
        }
        .um-role-karyawan { background: rgba(110,231,183,0.10); color: var(--green-bright); }
        .um-role-atasan   { background: rgba(96,165,250,0.12);  color: var(--blue); }
        .um-role-admin    { background: rgba(251,191,36,0.12);  color: var(--amber); }
 
        /* ── Salary ── */
        .um-salary {
            font-size: 13px; font-weight: 600; color: var(--text-primary);
            font-variant-numeric: tabular-nums;
        }
        .um-salary-prefix { font-size: 10px; font-weight: 500; opacity: .5; margin-right: 2px; }
 
        /* ── Edit button ── */
        .um-edit-btn {
            display: inline-flex; align-items: center; gap: 5px;
            background: transparent; border: 1px solid var(--border-md);
            border-radius: var(--radius-sm); color: var(--text-sec);
            font-size: 11px; font-weight: 600; padding: 5px 12px;
            text-decoration: none; transition: all .15s;
        }
        .um-edit-btn:hover {
            background: rgba(110,231,183,0.08);
            border-color: var(--border-act); color: var(--green-bright);
        }
        .um-edit-icon { width: 12px; height: 12px; flex-shrink: 0; }
 
        /* ── Empty state ── */
        .um-empty {
            text-align: center; padding: 60px 20px;
            color: var(--text-faint); font-size: 13px;
        }
 
        /* ── Pagination wrapper ── */
        .um-pagination { padding: 14px 24px; border-top: 1px solid var(--border); background: var(--bg-raised); }
 
        /* ── Footer ── */
        .um-footer {
            padding: 13px 24px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            font-size: 11px; color: var(--text-faint);
            background: var(--bg-raised);
        }
    </style>
 
    @php
        $totalAll      = $users->total();
        $totalKaryawan = $users->getCollection()->where('role', 'karyawan')->count();
        $totalAtasan   = $users->getCollection()->where('role', 'atasan')->count();
    @endphp
 
    <div class="um-wrap">
 
        {{-- ── Stat cards ── --}}
        <div class="um-stats">
            <div class="um-stat s-all">
                <div class="um-stat-label">Total User</div>
                <div class="um-stat-value" style="color:var(--text-primary)">{{ $totalAll }}</div>
                <div class="um-stat-sub">pengguna terdaftar</div>
            </div>
            <div class="um-stat s-karyawan">
                <div class="um-stat-label">Karyawan</div>
                <div class="um-stat-value" style="color:#6ee7b7">{{ $users->getCollection()->where('role','karyawan')->count() }}</div>
                <div class="um-stat-sub">akun karyawan aktif</div>
            </div>
            <div class="um-stat s-atasan">
                <div class="um-stat-label">Atasan</div>
                <div class="um-stat-value" style="color:#60a5fa">{{ $users->getCollection()->where('role','atasan')->count() }}</div>
                <div class="um-stat-sub">akun atasan aktif</div>
            </div>
        </div>
 
        {{-- ── Main panel ── --}}
        <div class="um-panel">
 
            {{-- Toolbar --}}
            <div class="um-toolbar">
                <div class="um-toolbar-title">Daftar Pengguna</div>
                <a href="{{ route('admin.users.create') }}" class="um-add-btn">
                    <svg class="um-add-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah User Baru
                </a>
            </div>
 
            {{-- Flash message --}}
            @if (session('status'))
                <div class="um-flash">
                    <svg style="width:15px;height:15px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif
 
            {{-- Table --}}
            <div class="um-table-wrap">
                <table class="um-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th class="th-center">Role</th>
                            <th class="th-right">Gaji Pokok</th>
                            <th class="th-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                {{-- Name + email --}}
                                <td>
                                    <div style="display:flex; align-items:center; gap:12px;">
                                        <div class="um-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="um-name">{{ $user->name }}</div>
                                            <div class="um-email">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
 
                                {{-- Role --}}
                                <td class="td-center">
                                    @php
                                        $roleClass = match($user->role) {
                                            'atasan' => 'um-role-atasan',
                                            'admin'  => 'um-role-admin',
                                            default  => 'um-role-karyawan',
                                        };
                                    @endphp
                                    <span class="um-role {{ $roleClass }}">{{ ucfirst($user->role) }}</span>
                                </td>
 
                                {{-- Gaji pokok --}}
                                <td class="td-right">
                                    <span class="um-salary">
                                        <span class="um-salary-prefix">Rp</span>{{ number_format($user->gaji_pokok, 0, ',', '.') }}
                                    </span>
                                </td>
 
                                {{-- Edit --}}
                                <td class="td-center">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="um-edit-btn">
                                        <svg class="um-edit-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="um-empty">
                                        <div style="font-size:28px; opacity:.3; margin-bottom:10px;">👤</div>
                                        <div>Belum ada pengguna terdaftar.</div>
                                        <div style="font-size:11px; margin-top:4px;">Gunakan tombol "Tambah User Baru" untuk menambahkan akun.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
 
            {{-- Pagination --}}
            @if ($users->hasPages())
                <div class="um-pagination">
                    {{ $users->links() }}
                </div>
            @endif
 
            {{-- Footer --}}
            <div class="um-footer">
                <span>{{ $users->total() }} pengguna terdaftar</span>
                <span>Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}</span>
            </div>
 
        </div>
    </div>
</x-app-layout>