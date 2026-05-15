
Salin

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-3">
                <x-heroicon-s-shield-check class="w-5 h-5" style="color:#6ee7b7"/>
                <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Audit Log</span>
                <span style="color:rgba(167,243,208,0.4); font-size:13px;">/ Aktivitas Sistem</span>
            </div>
        </div>
    </x-slot>
 
    <style>
        :root {
            --bg-surface: #0d2b1a;
            --bg-raised:  #122e1d;
            --bg-hover:   #163522;
            --bg-code-old:#1a0d0d;
            --bg-code-new:#0a1f10;
            --border:     rgba(110,231,183,0.10);
            --border-md:  rgba(110,231,183,0.18);
            --border-act: rgba(110,231,183,0.40);
            --green-bright:#6ee7b7;
            --text-primary:#e8fff5;
            --text-sec:   rgba(167,243,208,0.65);
            --text-faint: rgba(167,243,208,0.30);
            --red:        #f87171;
            --red-border: rgba(248,113,113,0.20);
            --red-bg:     rgba(248,113,113,0.07);
            --green-bg:   rgba(110,231,183,0.07);
            --green-border:rgba(110,231,183,0.20);
            --amber:      #fbbf24;
            --blue:       #60a5fa;
            --purple:     #c084fc;
            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  14px;
        }
        * { box-sizing: border-box; }
        .al-wrap { padding: 28px 24px; }
 
        /* ── Panel ── */
        .al-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
 
        /* ── Toolbar ── */
        .al-toolbar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
        }
        .al-toolbar-title { font-size: 13px; font-weight: 600; color: var(--text-sec); }
        .al-count-badge {
            display: inline-flex; align-items: center;
            background: rgba(110,231,183,0.08); border: 1px solid var(--border-md);
            border-radius: 20px; padding: 3px 11px;
            font-size: 11px; font-weight: 600; color: var(--green-bright);
        }
 
        /* ── Log list ── */
        .al-list { list-style: none; margin: 0; padding: 0; }
 
        .al-item {
            display: grid;
            grid-template-columns: 140px 160px 1fr;
            gap: 0;
            border-bottom: 1px solid var(--border);
            transition: background .1s;
        }
        .al-item:last-child { border-bottom: none; }
        .al-item:hover { background: var(--bg-hover); }
 
        @media(max-width:720px){
            .al-item { grid-template-columns: 1fr; }
        }
 
        .al-col {
            padding: 16px 20px;
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column; justify-content: flex-start; gap: 4px;
        }
        .al-col:last-child { border-right: none; }
 
        /* ── Time col ── */
        .al-time {
            font-size: 12px; font-weight: 600; color: var(--text-primary);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .al-date { font-size: 10px; color: var(--text-faint); margin-top: 2px; }
 
        /* ── Actor col ── */
        .al-actor-row { display: flex; align-items: center; gap: 8px; }
        .al-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: rgba(110,231,183,0.10); border: 1px solid var(--border-md);
            color: var(--green-bright); font-size: 10px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .al-actor-name { font-size: 12px; font-weight: 600; color: var(--text-primary); }
 
        /* ── Activity col ── */
        .al-activity-name {
            font-size: 13px; font-weight: 600; color: var(--text-primary);
        }
        .al-model-tag {
            display: inline-block;
            font-size: 10px; font-weight: 600; letter-spacing: 0.04em;
            background: rgba(192,132,252,0.10); border: 1px solid rgba(192,132,252,0.20);
            color: var(--purple); border-radius: 4px; padding: 2px 7px;
            margin-top: 4px;
        }
 
        /* ── Diff section ── */
        .al-diff { display: flex; flex-direction: column; gap: 10px; width: 100%; }
        .al-diff-block { border-radius: var(--radius-sm); overflow: hidden; }
 
        .al-diff-header {
            display: flex; align-items: center; gap: 6px;
            padding: 6px 12px;
            font-size: 10px; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase;
        }
        .al-diff-header.old {
            background: var(--red-bg); border: 1px solid var(--red-border); border-bottom: none;
            color: var(--red); border-radius: var(--radius-sm) var(--radius-sm) 0 0;
        }
        .al-diff-header.new {
            background: var(--green-bg); border: 1px solid var(--green-border); border-bottom: none;
            color: var(--green-bright); border-radius: var(--radius-sm) var(--radius-sm) 0 0;
        }
        .al-diff-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
        .al-diff-dot.old { background: var(--red); }
        .al-diff-dot.new { background: var(--green-bright); }
 
        .al-diff-code {
            margin: 0; padding: 10px 12px;
            font-family: 'SF Mono', 'Fira Code', 'Courier New', monospace;
            font-size: 11px; line-height: 1.7;
            white-space: pre-wrap; word-break: break-all;
            border-radius: 0 0 var(--radius-sm) var(--radius-sm);
        }
        .al-diff-code.old {
            background: var(--bg-code-old);
            color: #fca5a5;
            border: 1px solid var(--red-border); border-top: none;
        }
        .al-diff-code.new {
            background: var(--bg-code-new);
            color: #86efac;
            border: 1px solid var(--green-border); border-top: none;
        }
        .al-no-diff {
            font-size: 11px; color: var(--text-faint); font-style: italic;
        }
 
        /* ── Empty state ── */
        .al-empty {
            text-align: center; padding: 60px 20px;
            color: var(--text-faint); font-size: 13px;
        }
 
        /* ── Pagination ── */
        .al-pagination {
            padding: 14px 24px; border-top: 1px solid var(--border);
            background: var(--bg-raised);
        }
 
        /* ── Footer ── */
        .al-footer {
            padding: 13px 24px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            font-size: 11px; color: var(--text-faint);
            background: var(--bg-raised);
        }
    </style>
 
    <div class="al-wrap">
        <div class="al-panel">
 
            {{-- Toolbar --}}
            <div class="al-toolbar">
                <div class="al-toolbar-title">Catatan Aktivitas Sistem</div>
                <div class="al-count-badge">{{ $logs->total() }} entri tercatat</div>
            </div>
 
            {{-- Log entries --}}
            @forelse ($logs as $log)
                <div class="al-item">
 
                    {{-- Waktu --}}
                    <div class="al-col">
                        <div class="al-time">{{ $log->created_at->format('H:i:s') }}</div>
                        <div class="al-date">{{ $log->created_at->format('d M Y') }}</div>
                    </div>
 
                    {{-- Pelaku --}}
                    <div class="al-col">
                        <div class="al-actor-row">
                            <div class="al-avatar">
                                {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                            </div>
                            <div class="al-actor-name">{{ $log->user->name ?? 'System' }}</div>
                        </div>
                        @php
                            $role = $log->user->role ?? null;
                            $roleLabel = match($role) {
                                'admin'    => ['label' => 'Admin',    'color' => '#fbbf24', 'bg' => 'rgba(251,191,36,0.10)'],
                                'atasan'   => ['label' => 'Atasan',   'color' => '#60a5fa', 'bg' => 'rgba(96,165,250,0.10)'],
                                'karyawan' => ['label' => 'Karyawan', 'color' => '#6ee7b7', 'bg' => 'rgba(110,231,183,0.10)'],
                                default    => null,
                            };
                        @endphp
                        @if($roleLabel)
                            <div style="margin-top:5px;">
                                <span style="display:inline-block; font-size:10px; font-weight:700; letter-spacing:0.05em; text-transform:uppercase; border-radius:4px; padding:2px 8px; color:{{ $roleLabel['color'] }}; background:{{ $roleLabel['bg'] }};">
                                    {{ $roleLabel['label'] }}
                                </span>
                            </div>
                        @endif
                    </div>
 
                    {{-- Aktivitas + diff --}}
                    <div class="al-col">
                        <div class="al-activity-name">
                            {{ ucwords(str_replace('_', ' ', $log->activity)) }}
                        </div>
                        <div>
                            <span class="al-model-tag">
                                {{ str_replace('App\\Models\\', '', $log->auditable_type) }} #{{ $log->auditable_id }}
                            </span>
                        </div>
 
                        @if($log->old_values || $log->new_values)
                            <div class="al-diff" style="margin-top:12px;">
                                @if($log->old_values)
                                    <div class="al-diff-block">
                                        <div class="al-diff-header old">
                                            <span class="al-diff-dot old"></span>
                                            Data Lama
                                        </div>
                                        <pre class="al-diff-code old">@json($log->old_values, JSON_PRETTY_PRINT)</pre>
                                    </div>
                                @endif
                                @if($log->new_values)
                                    <div class="al-diff-block">
                                        <div class="al-diff-header new">
                                            <span class="al-diff-dot new"></span>
                                            Data Baru
                                        </div>
                                        <pre class="al-diff-code new">@json($log->new_values, JSON_PRETTY_PRINT)</pre>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="al-no-diff" style="margin-top:8px;">Tidak ada detail perubahan data.</div>
                        @endif
                    </div>
 
                </div>
            @empty
                <div class="al-empty">
                    <div style="font-size:28px; opacity:.3; margin-bottom:10px;">🛡️</div>
                    <div>Belum ada aktivitas yang tercatat.</div>
                    <div style="font-size:11px; margin-top:4px;">Log akan muncul otomatis saat ada aktivitas di sistem.</div>
                </div>
            @endforelse
 
            {{-- Pagination --}}
            @if ($logs->hasPages())
                <div class="al-pagination">
                    {{ $logs->links() }}
                </div>
            @endif
 
            {{-- Footer --}}
            <div class="al-footer">
                <span>Log bersifat read-only &bull; tidak dapat diubah</span>
                <span>Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}</span>
            </div>
 
        </div>
    </div>
</x-app-layout>
 