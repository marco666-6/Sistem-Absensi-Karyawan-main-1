<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <x-heroicon-s-clock class="w-5 h-5" style="color:#6ee7b7"/>
            <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Persetujuan Lembur</span>
            <span style="color:rgba(167,243,208,0.4); font-size:13px;">/ Proses Pengajuan</span>
        </div>
    </x-slot>

    <style>
        :root {
            --bg-surface: #0d2b1a;
            --bg-raised:  #122e1d;
            --bg-hover:   #163522;
            --bg-input:   #071c10;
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
        .op-wrap { padding: 28px 24px; display: flex; justify-content: center; }
        .op-container { width: 100%; max-width: 640px; display: flex; flex-direction: column; gap: 16px; }

        /* ── Back link ── */
        .op-back {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; color: var(--text-faint); text-decoration: none;
            transition: color .15s;
        }
        .op-back:hover { color: var(--green-bright); }

        /* ── Card ── */
        .op-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .op-card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px;
        }
        .op-card-title {
            font-size: 13px; font-weight: 600; color: var(--text-sec);
        }
        .op-card-body { padding: 24px; }

        /* ── Status badge ── */
        .op-badge {
            display: inline-block; font-size: 10px; font-weight: 700;
            letter-spacing: .05em; text-transform: uppercase;
            border-radius: 4px; padding: 3px 10px;
        }
        .op-badge.pending  { background: var(--amber-bg);  color: var(--amber);  border: 1px solid var(--amber-border); }
        .op-badge.approved { background: rgba(110,231,183,0.10); color: var(--green-bright); border: 1px solid rgba(110,231,183,0.22); }
        .op-badge.rejected { background: var(--red-bg);    color: var(--red);    border: 1px solid var(--red-border); }

        /* ── Detail rows ── */
        .op-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        @media(max-width:480px){ .op-detail-grid{ grid-template-columns: 1fr; } }

        .op-detail-item {
            background: var(--bg-raised);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 14px 16px;
        }
        .op-detail-label {
            font-size: 10px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--text-faint); margin-bottom: 5px;
        }
        .op-detail-value {
            font-size: 14px; font-weight: 600; color: var(--text-primary);
        }
        .op-detail-value.time {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 13px;
            color: var(--orange);
        }

        /* ── Reason box ── */
        .op-reason {
            background: var(--bg-raised);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            margin-top: 12px;
        }
        .op-reason-label {
            font-size: 10px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--text-faint); margin-bottom: 7px;
        }
        .op-reason-text {
            font-size: 13px; color: var(--text-sec); line-height: 1.6;
        }

        /* ── Divider ── */
        .op-divider {
            border: none; border-top: 1px solid var(--border); margin: 0;
        }

        /* ── Form fields ── */
        .op-field { margin-bottom: 16px; }
        .op-field:last-of-type { margin-bottom: 0; }

        .op-label {
            display: block; font-size: 11px; font-weight: 700;
            letter-spacing: .07em; text-transform: uppercase;
            color: var(--text-faint); margin-bottom: 7px;
        }

        /* ── Decision toggle ── */
        .op-decision-group {
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
        }
        .op-decision-option { display: none; }
        .op-decision-label {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 11px 16px; border-radius: var(--radius-md);
            border: 1px solid var(--border-md);
            font-size: 13px; font-weight: 600; color: var(--text-faint);
            cursor: pointer; transition: all .15s; text-align: center;
            background: var(--bg-input);
        }
        .op-decision-option:checked + .op-decision-label {
            border-color: var(--border-act);
        }
        .op-decision-option[value="approved"]:checked + .op-decision-label {
            background: rgba(110,231,183,0.10);
            color: var(--green-bright);
            border-color: rgba(110,231,183,0.35);
        }
        .op-decision-option[value="rejected"]:checked + .op-decision-label {
            background: var(--red-bg);
            color: var(--red);
            border-color: var(--red-border);
        }
        .op-decision-label:hover {
            border-color: var(--border-act); color: var(--text-sec);
        }

        /* ── Textarea ── */
        .op-textarea {
            width: 100%; background: var(--bg-input);
            border: 1px solid var(--border-md); border-radius: var(--radius-sm);
            color: var(--text-primary); font-size: 13px;
            padding: 10px 14px; resize: vertical; min-height: 90px;
            outline: none; transition: border-color .15s; line-height: 1.6;
            font-family: inherit;
        }
        .op-textarea::placeholder { color: var(--text-faint); }
        .op-textarea:focus { border-color: var(--border-act); }

        /* ── Error ── */
        .op-error { font-size: 11px; color: var(--red); margin-top: 5px; }

        /* ── Footer actions ── */
        .op-actions {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            background: var(--bg-raised);
            gap: 12px;
        }
        .op-cancel {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; color: var(--text-faint); text-decoration: none;
            padding: 7px 14px; border: 1px solid var(--border);
            border-radius: var(--radius-sm); transition: all .15s;
        }
        .op-cancel:hover { color: var(--text-sec); border-color: var(--border-md); }
        .op-submit {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(110,231,183,0.12); border: 1px solid var(--border-md);
            border-radius: var(--radius-sm); color: var(--green-bright);
            font-size: 13px; font-weight: 600; padding: 8px 22px;
            cursor: pointer; transition: all .15s;
        }
        .op-submit:hover { background: rgba(110,231,183,0.20); border-color: var(--border-act); }
    </style>

    <div class="op-wrap">
        <div class="op-container">

            {{-- Back --}}
            <a href="{{ route('atasan.overtime.index') }}" class="op-back">
                <svg style="width:13px;height:13px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke daftar lembur
            </a>

            {{-- Detail card --}}
            <div class="op-card">
                <div class="op-card-header">
                    <div class="op-card-title">Detail Pengajuan</div>
                    @php $st = $overtime->status; @endphp
                    <span class="op-badge {{ $st }}">
                        {{ match($st) { 'approved'=>'Disetujui', 'rejected'=>'Ditolak', default=>'Pending' } }}
                    </span>
                </div>
                <div class="op-card-body">

                    {{-- Karyawan header --}}
                    <div style="display:flex; align-items:center; gap:12px; margin-bottom:18px;">
                        <div style="width:42px;height:42px;border-radius:50%;background:rgba(110,231,183,0.10);border:1px solid var(--border-md);color:var(--green-bright);font-size:16px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            {{ strtoupper(substr($overtime->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size:15px;font-weight:700;color:var(--text-primary);">{{ $overtime->user->name }}</div>
                            <div style="font-size:11px;color:var(--text-faint);margin-top:2px;">Pengajuan Lembur</div>
                        </div>
                    </div>

                    {{-- Detail grid --}}
                    <div class="op-detail-grid">
                        <div class="op-detail-item">
                            <div class="op-detail-label">Tanggal</div>
                            <div class="op-detail-value">
                                {{ \Carbon\Carbon::parse($overtime->overtime_date)->translatedFormat('d F Y') }}
                            </div>
                        </div>
                        <div class="op-detail-item">
                            <div class="op-detail-label">Waktu Lembur</div>
                            <div class="op-detail-value time">
                                <svg style="width:13px;height:13px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($overtime->start_time)->format('H:i') }}
                                –
                                {{ \Carbon\Carbon::parse($overtime->end_time)->format('H:i') }}
                            </div>
                        </div>
                    </div>

                    {{-- Alasan --}}
                    <div class="op-reason">
                        <div class="op-reason-label">Alasan Pengajuan</div>
                        <div class="op-reason-text">{{ $overtime->reason ?? '—' }}</div>
                    </div>

                </div>
            </div>

            {{-- Decision card --}}
            <div class="op-card">
                <div class="op-card-header">
                    <div class="op-card-title">Berikan Keputusan</div>
                </div>

                <form method="POST" action="{{ route('atasan.overtime.update', $overtime) }}">
                    @csrf
                    @method('PUT')

                    <div class="op-card-body" style="display:flex;flex-direction:column;gap:18px;">

                        {{-- Decision toggle --}}
                        <div class="op-field" style="margin-bottom:0;">
                            <label class="op-label">Keputusan</label>
                            <div class="op-decision-group">
                                <div>
                                    <input type="radio" id="dec-approve" name="status" value="approved" class="op-decision-option"
                                        {{ old('status', $overtime->status) == 'approved' ? 'checked' : '' }} required>
                                    <label for="dec-approve" class="op-decision-label">
                                        <svg style="width:15px;height:15px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Setujui
                                    </label>
                                </div>
                                <div>
                                    <input type="radio" id="dec-reject" name="status" value="rejected" class="op-decision-option"
                                        {{ old('status', $overtime->status) == 'rejected' ? 'checked' : '' }}>
                                    <label for="dec-reject" class="op-decision-label">
                                        <svg style="width:15px;height:15px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Tolak
                                    </label>
                                </div>
                            </div>
                            @error('status')
                                <div class="op-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Catatan --}}
                        <div class="op-field" style="margin-bottom:0;">
                            <label for="approver_notes" class="op-label">Catatan Atasan <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:10px;">(opsional)</span></label>
                            <textarea id="approver_notes" name="approver_notes" class="op-textarea"
                                placeholder="Tulis catatan atau alasan keputusan Anda...">{{ old('approver_notes', $overtime->approver_notes) }}</textarea>
                            @error('approver_notes')
                                <div class="op-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="op-actions">
                        <a href="{{ route('atasan.overtime.index') }}" class="op-cancel">
                            Batal
                        </a>
                        <button type="submit" class="op-submit">
                            <svg style="width:14px;height:14px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Keputusan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>