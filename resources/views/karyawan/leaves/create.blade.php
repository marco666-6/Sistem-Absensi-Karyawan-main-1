<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight">
            {{ __('Form Pengajuan Cuti / Izin') }}
        </h2>
    </x-slot>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        .fl-root {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(145deg, #0a2e1a 0%, #0f3d24 40%, #0a2e1a 100%);
            min-height: 100vh;
            padding: 32px 16px;
        }

        .fl-inner {
            max-width: 520px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Badge */
        .fl-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(52, 211, 153, 0.12);
            border: 1px solid rgba(52, 211, 153, 0.25);
            color: #6ee7b7;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 100px;
        }

        .fl-badge-dot {
            width: 6px; height: 6px;
            background: #34d399;
            border-radius: 50%;
            animation: fl-pulse 1.8s ease-in-out infinite;
        }

        @keyframes fl-pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.4; transform: scale(0.65); }
        }

        /* Alert */
        .fl-alert-success {
            background: rgba(52, 211, 153, 0.10);
            border: 1px solid rgba(52, 211, 153, 0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #a7f3d0;
        }

        .fl-alert-error-box {
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #fca5a5;
        }

        /* Card */
        .fl-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(52, 211, 153, 0.18);
            border-radius: 22px;
            padding: 28px 26px;
            position: relative;
            overflow: hidden;
        }

        .fl-card::before {
            content: '';
            position: absolute;
            top: -70px; right: -70px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.07) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .fl-card-title {
            font-size: 18px;
            font-weight: 800;
            color: #ecfdf5;
            letter-spacing: -0.3px;
            margin-bottom: 4px;
        }

        .fl-card-sub {
            font-size: 13px;
            color: #6ee7b7;
            font-weight: 500;
            margin-bottom: 24px;
        }

        .fl-divider {
            height: 1px;
            background: rgba(52, 211, 153, 0.15);
            margin-bottom: 24px;
        }

        /* Field */
        .fl-field { margin-bottom: 20px; }

        .fl-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #6ee7b7;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .fl-input,
        .fl-select,
        .fl-textarea {
            display: block;
            width: 100%;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(52, 211, 153, 0.20);
            border-radius: 12px;
            padding: 12px 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #ecfdf5;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease;
            -webkit-appearance: none;
        }

        .fl-input:focus,
        .fl-select:focus,
        .fl-textarea:focus {
            border-color: rgba(52, 211, 153, 0.55);
            background: rgba(0, 0, 0, 0.35);
        }

        .fl-input::placeholder,
        .fl-textarea::placeholder {
            color: rgba(167, 243, 208, 0.35);
        }

        .fl-input::-webkit-calendar-picker-indicator {
            filter: invert(0.7) sepia(1) saturate(2) hue-rotate(100deg);
            cursor: pointer;
        }

        /* Select custom arrow */
        .fl-select-wrap {
            position: relative;
        }

        .fl-select-wrap::after {
            content: '';
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 0; height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid #6ee7b7;
            pointer-events: none;
        }

        .fl-select {
            cursor: pointer;
            padding-right: 36px;
            appearance: none;
            -webkit-appearance: none;
        }

        .fl-select option {
            background: #0f3d24;
            color: #ecfdf5;
        }

        /* Type pills */
        .fl-type-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .fl-pill {
            padding: 8px 16px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid rgba(52, 211, 153, 0.22);
            background: rgba(0, 0, 0, 0.20);
            color: rgba(167, 243, 208, 0.6);
            transition: all 0.15s ease;
            user-select: none;
        }

        .fl-pill:hover {
            border-color: rgba(52, 211, 153, 0.45);
            color: #a7f3d0;
        }

        .fl-pill.active-cuti  { background: rgba(52, 211, 153, 0.18); border-color: #34d399; color: #ecfdf5; }
        .fl-pill.active-izin  { background: rgba(251, 191, 36, 0.18); border-color: #fbbf24; color: #fde68a; }
        .fl-pill.active-sakit { background: rgba(239, 68, 68, 0.18);  border-color: #f87171; color: #fecaca; }

        /* Textarea */
        .fl-textarea {
            resize: vertical;
            min-height: 100px;
            line-height: 1.6;
        }

        /* File upload */
        .fl-file-area {
            border: 1.5px dashed rgba(52, 211, 153, 0.28);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            position: relative;
        }

        .fl-file-area:hover {
            border-color: rgba(52, 211, 153, 0.55);
            background: rgba(52, 211, 153, 0.04);
        }

        .fl-file-area input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .fl-file-icon {
            width: 36px; height: 36px;
            background: rgba(52, 211, 153, 0.12);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
        }

        .fl-file-label {
            font-size: 13px;
            font-weight: 600;
            color: #6ee7b7;
            margin-bottom: 4px;
        }

        .fl-file-hint {
            font-size: 11px;
            color: rgba(167, 243, 208, 0.45);
        }

        .fl-file-name {
            font-size: 12px;
            color: #a7f3d0;
            margin-top: 8px;
            font-weight: 500;
        }

        /* 2-col date row */
        .fl-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        /* Duration hint */
        .fl-duration {
            font-size: 12px;
            color: rgba(167, 243, 208, 0.5);
            font-weight: 500;
            margin-top: -12px;
            margin-bottom: 20px;
        }

        /* Error */
        .fl-error {
            margin-top: 6px;
            font-size: 12px;
            color: #fca5a5;
            font-weight: 500;
        }

        /* Actions */
        .fl-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
        }

        .fl-btn-cancel {
            flex: 1;
            padding: 13px 20px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(52, 211, 153, 0.20);
            color: #6ee7b7;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: background 0.15s;
        }

        .fl-btn-cancel:hover { background: rgba(52, 211, 153, 0.08); }

        .fl-btn-submit {
            flex: 2;
            padding: 13px 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.15s, transform 0.15s;
        }

        .fl-btn-submit:hover  { opacity: 0.92; }
        .fl-btn-submit:active { transform: scale(0.98); opacity: 0.85; }

        /* Info card */
        .fl-card-info {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(52, 211, 153, 0.12);
            border-radius: 18px;
            padding: 18px 20px;
        }

        .fl-info-title {
            font-size: 11px;
            font-weight: 700;
            color: #6ee7b7;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .fl-info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .fl-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #a7f3d0;
            line-height: 1.5;
        }

        .fl-info-icon {
            width: 20px; height: 20px;
            background: rgba(52, 211, 153, 0.14);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        @media (max-width: 480px) {
            .fl-row    { grid-template-columns: 1fr; }
            .fl-card   { padding: 22px 18px; }
            .fl-actions { flex-direction: column-reverse; }
            .fl-btn-cancel,
            .fl-btn-submit { flex: unset; width: 100%; }
        }
    </style>

    <div class="fl-root">
        <div class="fl-inner">

            {{-- Badge --}}
            <div>
                <span class="fl-badge">
                    <span class="fl-badge-dot"></span>
                    Pengajuan Cuti / Izin
                </span>
            </div>

            {{-- Alerts --}}
            @if (session('status'))
                <div class="fl-alert-success">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="fl-alert-error-box">{{ session('error') }}</div>
            @endif

            {{-- Form Card --}}
            <div class="fl-card">
                <p class="fl-card-title">Form Pengajuan Cuti / Izin</p>
                <p class="fl-card-sub">Pilih jenis dan lengkapi data pengajuan</p>
                <div class="fl-divider"></div>

                <form method="POST" action="{{ route('karyawan.leaves.store') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Jenis Pengajuan — Pill Selector --}}
                    <div class="fl-field">
                        <label class="fl-label">Jenis Pengajuan</label>
                        <input type="hidden" name="type" id="type-input" value="{{ old('type', 'cuti') }}" required>
                        <div class="fl-type-pills">
                            <div class="fl-pill" data-value="cuti" onclick="selectType('cuti')">
                                Cuti
                            </div>
                            <div class="fl-pill" data-value="izin" onclick="selectType('izin')">
                                Izin
                            </div>
                            <div class="fl-pill" data-value="sakit" onclick="selectType('sakit')">
                                Sakit
                            </div>
                        </div>
                        @error('type')
                            <p class="fl-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Mulai & Selesai --}}
                    <div class="fl-row">
                        <div class="fl-field" style="margin-bottom:0;">
                            <label class="fl-label" for="start_date">Tanggal Mulai</label>
                            <input
                                id="start_date"
                                class="fl-input"
                                type="date"
                                name="start_date"
                                value="{{ old('start_date') }}"
                                required
                            >
                            @error('start_date')
                                <p class="fl-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="fl-field" style="margin-bottom:0;">
                            <label class="fl-label" for="end_date">Tanggal Selesai</label>
                            <input
                                id="end_date"
                                class="fl-input"
                                type="date"
                                name="end_date"
                                value="{{ old('end_date') }}"
                                required
                            >
                            @error('end_date')
                                <p class="fl-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Durasi hint --}}
                    <p id="duration-text" class="fl-duration" style="margin-top:10px; margin-bottom:20px;"></p>

                    {{-- Alasan --}}
                    <div class="fl-field">
                        <label class="fl-label" for="reason">Alasan</label>
                        <textarea
                            id="reason"
                            name="reason"
                            class="fl-textarea"
                            rows="4"
                            placeholder="Jelaskan alasan pengajuan secara singkat dan jelas..."
                            required
                        >{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="fl-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Dokumen Bukti --}}
                    <div class="fl-field">
                        <label class="fl-label">Dokumen Bukti <span style="font-weight:400;opacity:0.6;">(Opsional)</span></label>
                        <div class="fl-file-area" id="file-area">
                            <input
                                id="proof_document"
                                name="proof_document"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                onchange="onFileChange(this)"
                            >
                            <div class="fl-file-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                            </div>
                            <p class="fl-file-label">Klik atau seret file ke sini</p>
                            <p class="fl-file-hint">JPG, PNG, PDF &nbsp;·&nbsp; Maks. 2MB</p>
                            <p class="fl-file-name" id="file-name"></p>
                        </div>
                        @error('proof_document')
                            <p class="fl-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="fl-actions">
                        <a href="{{ url()->previous() }}" class="fl-btn-cancel">Batal</a>
                        <button type="submit" class="fl-btn-submit">Ajukan Sekarang</button>
                    </div>

                </form>
            </div>

            {{-- Info Card --}}
            <div class="fl-card-info">
                <p class="fl-info-title">Ketentuan</p>
                <div class="fl-info-list">
                    <div class="fl-info-item">
                        <div class="fl-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2"><polyline points="2,5 4,7.5 8,2.5"/></svg>
                        </div>
                        Pengajuan harus dilakukan minimal 1 hari sebelum tanggal mulai
                    </div>
                    <div class="fl-info-item">
                        <div class="fl-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2"><polyline points="2,5 4,7.5 8,2.5"/></svg>
                        </div>
                        Dokumen bukti wajib dilampirkan untuk pengajuan sakit
                    </div>
                    <div class="fl-info-item">
                        <div class="fl-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2"><polyline points="2,5 4,7.5 8,2.5"/></svg>
                        </div>
                        Status pengajuan dapat dipantau di halaman riwayat
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // --- Pill type selector ---
        const oldType = "{{ old('type', 'cuti') }}";
        selectType(oldType);

        function selectType(value) {
            document.getElementById('type-input').value = value;
            document.querySelectorAll('.fl-pill').forEach(p => {
                p.classList.remove('active-cuti', 'active-izin', 'active-sakit');
                if (p.dataset.value === value) {
                    p.classList.add('active-' + value);
                }
            });
        }

        // --- Durasi otomatis ---
        const startEl    = document.getElementById('start_date');
        const endEl      = document.getElementById('end_date');
        const durText    = document.getElementById('duration-text');

        function calcDuration() {
            if (!startEl.value || !endEl.value) { durText.textContent = ''; return; }
            const ms   = new Date(endEl.value) - new Date(startEl.value);
            const days = Math.round(ms / 86400000) + 1;
            if (days < 1) { durText.textContent = 'Tanggal selesai tidak valid'; return; }
            durText.textContent = 'Durasi: ' + days + ' hari kerja';
        }

        startEl.addEventListener('change', calcDuration);
        endEl.addEventListener('change', calcDuration);

        // --- File name display ---
        function onFileChange(input) {
            const nameEl = document.getElementById('file-name');
            if (input.files && input.files[0]) {
                nameEl.textContent = input.files[0].name;
            } else {
                nameEl.textContent = '';
            }
        }
    </script>

</x-app-layout>