<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <x-heroicon-s-document-text class="w-5 h-5" style="color:#6ee7b7"/>
            <span style="color:#ecfdf5; font-size:15px; font-weight:600;">Persetujuan Cuti & Izin</span>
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
            --blue:       #60a5fa;
            --blue-bg:    rgba(96,165,250,0.08);
            --blue-border:rgba(96,165,250,0.22);
            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  14px;
        }
        * { box-sizing: border-box; }
        .lp-wrap { padding: 28px 24px; display: flex; justify-content: center; }
        .lp-container { width: 100%; max-width: 640px; display: flex; flex-direction: column; gap: 16px; }

        /* ── Back link ── */
        .lp-back {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; color: var(--text-faint); text-decoration: none;
            transition: color .15s;
        }
        .lp-back:hover { color: var(--green-bright); }

        /* ── Card ── */
        .lp-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .lp-card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-raised);
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
        }
        .lp-card-title { font-size: 13px; font-weight: 600; color: var(--text-sec); }
        .lp-card-body  { padding: 24px; display: flex; flex-direction: column; gap: 16px; }

        /* ── Status badge ── */
        .lp-badge {
            display: inline-block; font-size: 10px; font-weight: 700;
            letter-spacing: .05em; text-transform: uppercase;
            border-radius: 4px; padding: 3px 10px;
        }
        .lp-badge.pending  { background: var(--amber-bg);  color: var(--amber);  border: 1px solid var(--amber-border); }
        .lp-badge.approved { background: rgba(110,231,183,0.10); color: var(--green-bright); border: 1px solid rgba(110,231,183,0.22); }
        .lp-badge.rejected { background: var(--red-bg);    color: var(--red);    border: 1px solid var(--red-border); }

        /* ── Karyawan header ── */
        .lp-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            background: rgba(110,231,183,0.10); border: 1px solid var(--border-md);
            color: var(--green-bright); font-size: 16px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        /* ── Detail grid ── */
        .lp-detail-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
        }
        @media(max-width:480px){ .lp-detail-grid{ grid-template-columns: 1fr; } }

        .lp-detail-item {
            background: var(--bg-raised); border: 1px solid var(--border);
            border-radius: var(--radius-md); padding: 13px 16px;
        }
        .lp-detail-item.full { grid-column: 1 / -1; }
        .lp-detail-label {
            font-size: 10px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--text-faint); margin-bottom: 5px;
        }
        .lp-detail-value {
            font-size: 14px; font-weight: 600; color: var(--text-primary); line-height: 1.4;
        }
        .lp-detail-value.muted { color: var(--text-sec); font-weight: 400; font-size: 13px; line-height: 1.6; }

        /* ── Type badge ── */
        .lp-type {
            display: inline-block; font-size: 11px; font-weight: 700;
            letter-spacing: .04em; text-transform: uppercase;
            border-radius: 4px; padding: 3px 10px;
            background: rgba(110,231,183,0.08); color: var(--green-bright);
            border: 1px solid rgba(110,231,183,0.18);
        }

        /* ── Proof link ── */
        .lp-proof {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 12px; font-weight: 600; color: var(--blue);
            background: var(--blue-bg); border: 1px solid var(--blue-border);
            border-radius: 5px; padding: 5px 12px; text-decoration: none;
            transition: opacity .15s;
        }
        .lp-proof:hover { opacity: .8; }
        .lp-no-proof { font-size: 12px; color: var(--text-faint); }

        /* ── Form fields ── */
        .lp-label {
            display: block; font-size: 11px; font-weight: 700;
            letter-spacing: .07em; text-transform: uppercase;
            color: var(--text-faint); margin-bottom: 8px;
        }

        /* ── Decision toggle ── */
        .lp-decision-group { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .lp-decision-option { display: none; }
        .lp-decision-label {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 11px 16px; border-radius: var(--radius-md);
            border: 1px solid var(--border-md);
            font-size: 13px; font-weight: 600; color: var(--text-faint);
            cursor: pointer; transition: all .15s; background: var(--bg-input);
        }
        .lp-decision-option[value="approved"]:checked + .lp-decision-label {
            background: rgba(110,231,183,0.10); color: var(--green-bright);
            border-color: rgba(110,231,183,0.35);
        }
        .lp-decision-option[value="rejected"]:checked + .lp-decision-label {
            background: var(--red-bg); color: var(--red); border-color: var(--red-border);
        }
        .lp-decision-label:hover { border-color: var(--border-act); color: var(--text-sec); }

        /* ── Textarea ── */
        .lp-textarea {
            width: 100%; background: var(--bg-input);
            border: 1px solid var(--border-md); border-radius: var(--radius-sm);
            color: var(--text-primary); font-size: 13px;
            padding: 10px 14px; resize: vertical; min-height: 90px;
            outline: none; transition: border-color .15s; line-height: 1.6;
            font-family: inherit;
        }
        .lp-textarea::placeholder { color: var(--text-faint); }
        .lp-textarea:focus { border-color: var(--border-act); }

        /* ── Error ── */
        .lp-error { font-size: 11px; color: var(--red); margin-top: 5px; }

        /* ── Actions ── */
        .lp-actions {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 24px; border-top: 1px solid var(--border);
            background: var(--bg-raised); gap: 12px;
        }
        .lp-cancel {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; color: var(--text-faint); text-decoration: none;
            padding: 7px 14px; border: 1px solid var(--border);
            border-radius: var(--radius-sm); transition: all .15s;
        }
        .lp-cancel:hover { color: var(--text-sec); border-color: var(--border-md); }
        .lp-submit {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(110,231,183,0.12); border: 1px solid var(--border-md);
            border-radius: var(--radius-sm); color: var(--green-bright);
            font-size: 13px; font-weight: 600; padding: 8px 22px;
            cursor: pointer; transition: all .15s;
        }
        .lp-submit:hover { background: rgba(110,231,183,0.20); border-color: var(--border-act); }
    </style>

    <div class="lp-wrap">
        <div class="lp-container">

            {{-- Back --}}
            <a href="{{ route('atasan.leaves.index') }}" class="lp-back">
                <svg style="width:13px;height:13px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke daftar cuti & izin
            </a>

            {{-- Detail card --}}
            <div class="lp-card">
                <div class="lp-card-header">
                    <div class="lp-card-title">Detail Pengajuan</div>
                    @php $st = $leave->status; @endphp
                    <span class="lp-badge {{ $st }}">
                        {{ match($st) { 'approved'=>'Disetujui', 'rejected'=>'Ditolak', default=>'Pending' } }}
                    </span>
                </div>
                <div class="lp-card-body">

                    {{-- Karyawan header --}}
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div class="lp-avatar">
                            {{ strtoupper(substr($leave->user?->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size:15px; font-weight:700; color:var(--text-primary);">
                                {{ $leave->user?->name ?? 'User tidak ditemukan' }}
                            </div>
                            <div style="margin-top:5px;">
                                <span class="lp-type">{{ ucfirst($leave->type) }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Detail grid --}}
                    <div class="lp-detail-grid">
                        <div class="lp-detail-item">
                            <div class="lp-detail-label">Tanggal Mulai</div>
                            <div class="lp-detail-value">
                                {{ \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d F Y') }}
                            </div>
                        </div>
                        <div class="lp-detail-item">
                            <div class="lp-detail-label">Tanggal Selesai</div>
                            <div class="lp-detail-value">
                                {{ \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d F Y') }}
                            </div>
                        </div>

                        {{-- Alasan --}}
                        <div class="lp-detail-item full">
                            <div class="lp-detail-label">Alasan Pengajuan</div>
                            <div class="lp-detail-value muted">{{ $leave->reason ?? '—' }}</div>
                        </div>

                        {{-- Dokumen --}}
                        <div class="lp-detail-item full">
                            <div class="lp-detail-label">Dokumen Bukti</div>
                            <div style="margin-top:4px;">
                                @if($leave->proof_document)
                                    <a href="{{ asset('storage/' . $leave->proof_document) }}" target="_blank" class="lp-proof">
                                        <svg style="width:12px;height:12px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Lihat Dokumen
                                    </a>
                                @else
                                    <span class="lp-no-proof">Tidak ada dokumen terlampir</span>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Decision card --}}
            <div class="lp-card">
                <div class="lp-card-header">
                    <div class="lp-card-title">Berikan Keputusan</div>
                </div>

                <form method="POST" action="{{ route('atasan.leaves.update', $leave) }}">
                    @csrf
                    @method('PUT')

                    <div class="lp-card-body">

                        {{-- Decision toggle --}}
                        <div>
                            <label class="lp-label">Keputusan</label>
                            <div class="lp-decision-group">
                                <div>
                                    <input type="radio" id="dec-approve" name="status" value="approved"
                                        class="lp-decision-option"
                                        {{ old('status', $leave->status) == 'approved' ? 'checked' : '' }} required>
                                    <label for="dec-approve" class="lp-decision-label">
                                        <svg style="width:15px;height:15px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Setujui
                                    </label>
                                </div>
                                <div>
                                    <input type="radio" id="dec-reject" name="status" value="rejected"
                                        class="lp-decision-option"
                                        {{ old('status', $leave->status) == 'rejected' ? 'checked' : '' }}>
                                    <label for="dec-reject" class="lp-decision-label">
                                        <svg style="width:15px;height:15px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Tolak
                                    </label>
                                </div>
                            </div>
                            @error('status')
                                <div class="lp-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Catatan --}}
                        <div>
                            <label for="approver_notes" class="lp-label">
                                Catatan Atasan
                                <span style="font-weight:400; text-transform:none; letter-spacing:0; font-size:10px;">(opsional)</span>
                            </label>
                            <textarea id="approver_notes" name="approver_notes" class="lp-textarea"
                                placeholder="Tulis catatan atau alasan keputusan Anda...">{{ old('approver_notes', $leave->approver_notes) }}</textarea>
                            @error('approver_notes')
                                <div class="lp-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="lp-actions">
                        <a href="{{ route('atasan.leaves.index') }}" class="lp-cancel">Batal</a>
                        <button type="submit" class="lp-submit">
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