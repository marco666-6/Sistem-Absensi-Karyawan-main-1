<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white leading-tight">
            {{ __('Form Pengajuan Lembur') }}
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

        /* Field group */
        .fl-field {
            margin-bottom: 20px;
        }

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
        .fl-textarea:focus {
            border-color: rgba(52, 211, 153, 0.55);
            background: rgba(0, 0, 0, 0.35);
        }

        .fl-input::placeholder,
        .fl-textarea::placeholder {
            color: rgba(167, 243, 208, 0.35);
        }

        /* Color fix for date/time inputs */
        .fl-input::-webkit-calendar-picker-indicator {
            filter: invert(0.7) sepia(1) saturate(2) hue-rotate(100deg);
            cursor: pointer;
        }

        .fl-textarea {
            resize: vertical;
            min-height: 100px;
            line-height: 1.6;
        }

        /* 2-col grid for time */
        .fl-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        /* Validation error */
        .fl-error {
            margin-top: 6px;
            font-size: 12px;
            color: #fca5a5;
            font-weight: 500;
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

        .fl-alert-error {
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #fca5a5;
        }

        /* Footer actions */
        .fl-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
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

        .fl-btn-cancel:hover {
            background: rgba(52, 211, 153, 0.08);
        }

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
            text-align: center;
            transition: opacity 0.15s, transform 0.15s;
        }

        .fl-btn-submit:hover   { opacity: 0.92; }
        .fl-btn-submit:active  { transform: scale(0.98); opacity: 0.85; }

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
            .fl-row { grid-template-columns: 1fr; }
            .fl-card { padding: 22px 18px; }
        }
    </style>

    <div class="fl-root">
        <div class="fl-inner">

            {{-- Badge --}}
            <div>
                <span class="fl-badge">
                    <span class="fl-badge-dot"></span>
                    Pengajuan Lembur
                </span>
            </div>

            {{-- Alert --}}
            @if (session('status'))
                <div class="fl-alert-success">{{ session('status') }}</div>
            @endif

            @if (session('error'))
                <div class="fl-alert-error">{{ session('error') }}</div>
            @endif

            {{-- Form Card --}}
            <div class="fl-card">
                <p class="fl-card-title">Form Pengajuan Lembur</p>
                <p class="fl-card-sub">Isi data lembur dengan lengkap dan benar</p>
                <div class="fl-divider"></div>

                <form method="POST" action="{{ route('karyawan.overtime.store') }}">
                    @csrf

                    {{-- Tanggal --}}
                    <div class="fl-field">
                        <label class="fl-label" for="overtime_date">Tanggal Lembur</label>
                        <input
                            id="overtime_date"
                            class="fl-input"
                            type="date"
                            name="overtime_date"
                            value="{{ old('overtime_date') }}"
                            required
                            autofocus
                        >
                        @error('overtime_date')
                            <p class="fl-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jam Mulai & Selesai --}}
                    <div class="fl-row">
                        <div class="fl-field" style="margin-bottom:0;">
                            <label class="fl-label" for="start_time">Jam Mulai</label>
                            <input
                                id="start_time"
                                class="fl-input"
                                type="time"
                                name="start_time"
                                value="{{ old('start_time') }}"
                                required
                            >
                            @error('start_time')
                                <p class="fl-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="fl-field" style="margin-bottom:0;">
                            <label class="fl-label" for="end_time">Jam Selesai</label>
                            <input
                                id="end_time"
                                class="fl-input"
                                type="time"
                                name="end_time"
                                value="{{ old('end_time') }}"
                                required
                            >
                            @error('end_time')
                                <p class="fl-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Durasi otomatis --}}
                    <div style="margin-top:10px; margin-bottom:20px;">
                        <p id="duration-text" style="font-size:12px; color:rgba(167,243,208,0.5); font-weight:500;"></p>
                    </div>

                    {{-- Alasan --}}
                    <div class="fl-field">
                        <label class="fl-label" for="reason">Alasan Lembur</label>
                        <textarea
                            id="reason"
                            name="reason"
                            class="fl-textarea"
                            placeholder="Jelaskan alasan pengajuan lembur..."
                            required
                        >{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="fl-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="fl-actions">
                        <a href="{{ url()->previous() }}" class="fl-btn-cancel">Batal</a>
                        <button type="submit" class="fl-btn-submit">Ajukan Lembur</button>
                    </div>

                </form>
            </div>

            {{-- Info Card --}}
            <div class="fl-card-info">
                <p class="fl-info-title">Ketentuan</p>
                <div class="fl-info-list">
                    <div class="fl-info-item">
                        <div class="fl-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2">
                                <polyline points="2,5 4,7.5 8,2.5"/>
                            </svg>
                        </div>
                        Pengajuan harus dilakukan sebelum hari lembur berlangsung
                    </div>
                    <div class="fl-info-item">
                        <div class="fl-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2">
                                <polyline points="2,5 4,7.5 8,2.5"/>
                            </svg>
                        </div>
                        Lembur akan diproses setelah mendapat persetujuan atasan
                    </div>
                    <div class="fl-info-item">
                        <div class="fl-info-icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="#34d399" stroke-width="2">
                                <polyline points="2,5 4,7.5 8,2.5"/>
                            </svg>
                        </div>
                        Pastikan alasan diisi dengan jelas dan lengkap
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Hitung durasi otomatis
        const startInput = document.getElementById('start_time');
        const endInput   = document.getElementById('end_time');
        const durText    = document.getElementById('duration-text');

        function calcDuration() {
            if (!startInput.value || !endInput.value) {
                durText.textContent = '';
                return;
            }
            const [sh, sm] = startInput.value.split(':').map(Number);
            const [eh, em] = endInput.value.split(':').map(Number);
            let diff = (eh * 60 + em) - (sh * 60 + sm);
            if (diff < 0) diff += 24 * 60;
            const h = Math.floor(diff / 60);
            const m = diff % 60;
            durText.textContent = 'Durasi lembur: ' + h + ' jam ' + (m > 0 ? m + ' menit' : '');
        }

        startInput.addEventListener('change', calcDuration);
        endInput.addEventListener('change', calcDuration);
    </script>

</x-app-layout>