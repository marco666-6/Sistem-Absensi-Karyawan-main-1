<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold tracking-[0.2em] uppercase"
               style="color: rgba(167,243,208,0.35);">Sistem</p>
            <h2 class="text-2xl font-black tracking-tight mt-0.5" style="color: #f0faf5;">
                Pengaturan <span style="color: #34d399;">Sistem</span>
            </h2>
        </div>
    </x-slot>

    <style>
        /* ── Info Banner ── */
        .info-banner {
            background: #0d3320;
            border: 1px solid rgba(167,243,208,0.1);
            border-left: 3px solid #34d399;
            border-radius: 14px;
            padding: 18px 22px;
            display: flex; gap: 14px; align-items: flex-start;
        }
        .info-icon {
            width: 34px; height: 34px; border-radius: 9px;
            background: rgba(52,211,153,0.12);
            border: 1px solid rgba(52,211,153,0.2);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .info-title {
            font-size: 13px; font-weight: 800; color: #e8f5ee; margin-bottom: 8px;
        }
        .info-list {
            list-style: none; padding: 0; margin: 0;
            display: flex; flex-direction: column; gap: 5px;
        }
        .info-list li {
            font-size: 11px; color: rgba(167,243,208,0.5);
            display: flex; align-items: flex-start; gap: 7px;
        }
        .info-list li::before {
            content: '›'; font-weight: 800;
            color: #34d399; flex-shrink: 0; line-height: 1.4;
        }

        /* ── Main Card ── */
        .fc {
            background: #0d3320;
            border: 1px solid rgba(167,243,208,0.12);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0,0,0,0.3);
        }

        /* ── Section Groups ── */
        .fc-section {
            padding: 26px 28px;
            border-bottom: 1px solid rgba(167,243,208,0.07);
        }
        .fc-section:last-of-type { border-bottom: none; }

        .sec-head {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 20px;
        }
        .sec-icon {
            width: 36px; height: 36px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sec-title {
            font-size: 12px; font-weight: 800;
            color: #e8f5ee; letter-spacing: -0.01em;
        }
        .sec-sub {
            font-size: 10px; color: rgba(167,243,208,0.35); margin-top: 1px;
        }

        /* ── Field Row ── */
        .f-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
        }
        @media(max-width:560px) { .f-row { grid-template-columns: 1fr; } }
        .f-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 14px;
        }
        @media(max-width:680px) { .f-row-3 { grid-template-columns: 1fr; } }

        /* ── Field Group ── */
        .fg { display: flex; flex-direction: column; gap: 6px; }
        .fg label {
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.1em;
            color: rgba(167,243,208,0.38);
        }
        .fg input {
            font-family: inherit;
            font-size: 13px; font-weight: 500; color: #e8f5ee;
            background: rgba(167,243,208,0.05);
            border: 1px solid rgba(167,243,208,0.13);
            border-radius: 10px; padding: 11px 14px;
            outline: none; width: 100%; box-sizing: border-box;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .fg input:focus {
            border-color: rgba(52,211,153,0.4);
            background: rgba(52,211,153,0.05);
            box-shadow: 0 0 0 3px rgba(52,211,153,0.07);
        }
        .fg input::placeholder { color: rgba(167,243,208,0.18); }
        .fg-hint {
            font-size: 10px; color: rgba(167,243,208,0.22);
        }

        /* ── Time Input Visual ── */
        .time-display {
            display: flex; align-items: center; gap: 10px;
        }
        .time-badge {
            font-size: 11px; font-weight: 700;
            color: #34d399;
            background: rgba(52,211,153,0.1);
            border: 1px solid rgba(52,211,153,0.2);
            padding: 3px 10px; border-radius: 6px;
            white-space: nowrap;
        }

        /* ── Input with suffix ── */
        .input-suffix-wrap { position: relative; }
        .input-suffix {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            font-size: 10px; font-weight: 700;
            color: rgba(167,243,208,0.3); pointer-events: none;
        }
        .input-suffixed { padding-right: 44px !important; }

        /* ── Flash ── */
        .flash {
            margin: 0 28px 20px;
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px;
            background: rgba(52,211,153,0.08);
            border: 1px solid rgba(52,211,153,0.2);
            border-radius: 10px;
            font-size: 12px; font-weight: 600; color: #6ee7b7;
        }

        /* ── Footer ── */
        .fc-foot {
            padding: 18px 28px;
            border-top: 1px solid rgba(167,243,208,0.08);
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(0,0,0,0.1); gap: 12px; flex-wrap: wrap;
        }
        .fc-foot-hint { font-size: 11px; color: rgba(167,243,208,0.22); }
        .save-btn {
            font-family: inherit;
            font-size: 11px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.1em;
            color: #052e16; background: #34d399;
            border: none; border-radius: 10px;
            padding: 12px 28px; cursor: pointer;
            display: flex; align-items: center; gap: 8px;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        }
        .save-btn:hover {
            background: #10b981;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(52,211,153,0.25);
        }
        .save-btn:active { transform: scale(0.97); }
    </style>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- Info Banner --}}
            <div class="info-banner">
                <div class="info-icon">
                    <x-heroicon-s-information-circle class="w-4 h-4" style="color:#34d399;" />
                </div>
                <div>
                    <p class="info-title">Panduan Pengaturan</p>
                    <ul class="info-list">
                        <li>Perubahan akan langsung mempengaruhi seluruh sistem.</li>
                        <li>Jam masuk & pulang digunakan untuk validasi keterlambatan karyawan.</li>
                        <li>Koordinat kantor digunakan sebagai titik pusat absensi GPS.</li>
                        <li>Radius menentukan jarak maksimal karyawan boleh melakukan absensi.</li>
                    </ul>
                </div>
            </div>

            {{-- Main Card --}}
            <div class="fc">

                {{-- Flash --}}
                @if (session('status'))
                    <div style="padding-top:20px;">
                        <div class="flash">
                            <svg style="width:14px;height:14px;flex-shrink:0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf

                    {{-- Section 1: Jam Kerja --}}
                    <div class="fc-section">
                        <div class="sec-head">
                            <div class="sec-icon" style="background:rgba(52,211,153,0.1); border:1px solid rgba(52,211,153,0.2);">
                                <x-heroicon-o-clock class="w-4 h-4" style="color:#34d399;" />
                            </div>
                            <div>
                                <p class="sec-title">Jam Kerja</p>
                                <p class="sec-sub">Batas waktu masuk dan pulang karyawan</p>
                            </div>
                        </div>

                        <div class="f-row">
                            <div class="fg">
                                <label for="jam_masuk">Jam Masuk</label>
                                <input type="time" id="jam_masuk" name="jam_masuk"
                                       value="{{ old('jam_masuk', $settings['jam_masuk']->value ?? '') }}">
                                <p class="fg-hint">Batas toleransi jam masuk kerja</p>
                            </div>
                            <div class="fg">
                                <label for="jam_pulang">Jam Pulang</label>
                                <input type="time" id="jam_pulang" name="jam_pulang"
                                       value="{{ old('jam_pulang', $settings['jam_pulang']->value ?? '') }}">
                                <p class="fg-hint">Jam selesai kerja normal</p>
                            </div>
                        </div>
                    </div>

  

                    {{-- Footer --}}
                    <div class="fc-foot">
                        <p class="fc-foot-hint">* Perubahan berlaku segera setelah disimpan</p>
                        <button type="submit" class="save-btn">
                            <x-heroicon-o-check class="w-4 h-4" />
                            Simpan Pengaturan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>