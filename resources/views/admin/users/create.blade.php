<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">

            
            {{-- Judul --}}
            <div>
                <p class="text-xs font-bold tracking-[0.2em] uppercase"
                   style="color: rgba(167,243,208,0.35);">Manajemen User</p>
                <h2 class="text-2xl font-black tracking-tight mt-0.5" style="color: #f0faf5;">
                    Tambah <span style="color: #34d399;">User Baru</span>
                </h2>
            </div>

        </div>
    </x-slot>

    <style>
        .fc {
            background: #0d3320;
            border: 1px solid rgba(167,243,208,0.12);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0,0,0,0.3);
        }

        /* ── Card Header ── */
        .fc-head {
            padding: 22px 28px;
            border-bottom: 1px solid rgba(167,243,208,0.08);
            display: flex; align-items: center; gap: 14px;
            background: rgba(167,243,208,0.03);
        }
        .fc-head-icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: rgba(52,211,153,0.12);
            border: 1px solid rgba(52,211,153,0.2);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .fc-head-title {
            font-size: 14px; font-weight: 800;
            color: #e8f5ee; letter-spacing: -0.01em;
        }
        .fc-head-sub {
            font-size: 11px; color: rgba(167,243,208,0.35); margin-top: 2px;
        }

        /* ── Steps ── */
        .fc-steps {
            display: flex; align-items: center;
            padding: 0 28px;
            border-bottom: 1px solid rgba(167,243,208,0.08);
            background: rgba(0,0,0,0.12);
            gap: 4px;
        }
        .step {
            display: flex; align-items: center; gap: 7px;
            padding: 13px 16px 13px 0;
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.09em;
            color: rgba(167,243,208,0.25);
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .step.on { color: #34d399; border-bottom-color: #34d399; }
        .step-n {
            width: 19px; height: 19px; border-radius: 50%;
            font-size: 9px; font-weight: 800;
            display: flex; align-items: center; justify-content: center;
            background: rgba(167,243,208,0.07);
            border: 1px solid rgba(167,243,208,0.14);
            color: rgba(167,243,208,0.3);
        }
        .step.on .step-n {
            background: rgba(52,211,153,0.15);
            border-color: rgba(52,211,153,0.3);
            color: #34d399;
        }
        .step-sep {
            width: 20px; height: 1px;
            background: rgba(167,243,208,0.1);
            margin-bottom: 1px;
        }

        /* ── Form Body ── */
        .fc-body {
            padding: 28px;
            display: flex; flex-direction: column; gap: 22px;
        }

        /* ── Section Label ── */
        .sec-lbl {
            display: flex; align-items: center; gap: 10px;
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.12em;
            color: rgba(167,243,208,0.3);
        }
        .sec-lbl::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(167,243,208,0.07);
        }

        /* ── Field Row ── */
        .f-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
        }
        @media(max-width:560px) { .f-row { grid-template-columns: 1fr; } }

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
            font-size: 10px; color: rgba(167,243,208,0.22); margin-top: -1px;
        }
        .fg-err {
            font-size: 11px; color: #f87171;
            display: flex; align-items: center; gap: 4px;
        }

        /* ── Role Cards ── */
        .role-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
        }
        @media(max-width:560px) { .role-grid { grid-template-columns: 1fr; } }

        .ro { position: relative; }
        .ro input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }

        .rc {
            display: flex; align-items: center; gap: 12px;
            padding: 15px 16px; border-radius: 12px; cursor: pointer;
            background: rgba(167,243,208,0.04);
            border: 1px solid rgba(167,243,208,0.11);
            transition: all 0.18s; position: relative; overflow: hidden;
        }
        .rc::after {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at top left, rgba(52,211,153,0.07) 0%, transparent 65%);
            opacity: 0; transition: opacity 0.2s; pointer-events: none;
        }
        .rc:hover { border-color: rgba(167,243,208,0.22); }
        .rc:hover::after { opacity: 1; }

        .ro input:checked + .rc {
            background: rgba(52,211,153,0.09);
            border-color: rgba(52,211,153,0.38);
            box-shadow: 0 0 0 3px rgba(52,211,153,0.07);
        }
        .ro input:checked + .rc::after { opacity: 1; }

        .rc-icon {
            width: 36px; height: 36px; border-radius: 9px;
            background: rgba(167,243,208,0.07);
            border: 1px solid rgba(167,243,208,0.13);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: all 0.18s;
        }
        .ro input:checked + .rc .rc-icon {
            background: rgba(52,211,153,0.13);
            border-color: rgba(52,211,153,0.28);
        }
        .rc-name { font-size: 13px; font-weight: 700; color: #e8f5ee; }
        .rc-desc { font-size: 10px; color: rgba(167,243,208,0.32); margin-top: 1px; }

        .rc-check {
            margin-left: auto; flex-shrink: 0;
            width: 17px; height: 17px; border-radius: 50%;
            border: 2px solid rgba(167,243,208,0.18);
            display: flex; align-items: center; justify-content: center;
            transition: all 0.18s;
        }
        .ro input:checked + .rc .rc-check {
            background: #34d399; border-color: #34d399;
        }
        .rc-dot {
            width: 5px; height: 5px; border-radius: 50%;
            background: #052e16; opacity: 0; transition: opacity 0.15s;
        }
        .ro input:checked + .rc .rc-dot { opacity: 1; }

        /* ── Footer ── */
        .fc-foot {
            padding: 18px 28px;
            border-top: 1px solid rgba(167,243,208,0.08);
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(0,0,0,0.1);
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
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="fc">

                {{-- Card Header --}}
                <div class="fc-head">
                    <div class="fc-head-icon">
                        <x-heroicon-o-user-plus class="w-5 h-5" style="color:#34d399;" />
                    </div>
                    <div>
                        <p class="fc-head-title">Buat Akun Baru</p>
                        <p class="fc-head-sub">Lengkapi semua informasi untuk mendaftarkan pengguna baru</p>
                    </div>
                </div>

                {{-- Steps --}}
                <div class="fc-steps">
                    <div class="step on">
                        <div class="step-n">1</div>
                        Identitas
                    </div>
                    <div class="step-sep"></div>
                    <div class="step on">
                        <div class="step-n">2</div>
                        Role
                    </div>
                    <div class="step-sep"></div>
                    <div class="step on">
                        <div class="step-n">3</div>
                        Keamanan
                    </div>
                </div>

                {{-- Form --}}
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="fc-body">

                        {{-- 1: Identitas --}}
                        <p class="sec-lbl">Identitas Pengguna</p>

                        <div class="f-row">
                            <div class="fg">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" id="name" name="name"
                                       value="{{ old('name') }}" required autofocus
                                       placeholder="Contoh: Budi Santoso">
                                @error('name')
                                    <p class="fg-err">⚠ {{ $message }}</p>
                                @enderror
                            </div>
                            <div class="fg">
                                <label for="email">Alamat Email</label>
                                <input type="email" id="email" name="email"
                                       value="{{ old('email') }}" required
                                       placeholder="email@perusahaan.com">
                                @error('email')
                                    <p class="fg-err">⚠ {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- 2: Role --}}
                        <p class="sec-lbl">Hak Akses</p>

                        <div class="role-grid">
                            <div class="ro">
                                <input type="radio" id="r_karyawan" name="role" value="karyawan"
                                       {{ old('role','karyawan') == 'karyawan' ? 'checked' : '' }}>
                                <label class="rc" for="r_karyawan">
                                    <div class="rc-icon">
                                        <x-heroicon-o-user class="w-4 h-4" style="color:#6ee7b7;" />
                                    </div>
                                    <div>
                                        <p class="rc-name">Karyawan</p>
                                        <p class="rc-desc">Absensi, cuti & lembur</p>
                                    </div>
                                    <div class="rc-check"><div class="rc-dot"></div></div>
                                </label>
                            </div>
                            <div class="ro">
                                <input type="radio" id="r_atasan" name="role" value="atasan"
                                       {{ old('role') == 'atasan' ? 'checked' : '' }}>
                                <label class="rc" for="r_atasan">
                                    <div class="rc-icon">
                                        <x-heroicon-o-briefcase class="w-4 h-4" style="color:#6ee7b7;" />
                                    </div>
                                    <div>
                                        <p class="rc-name">Atasan</p>
                                        <p class="rc-desc">Persetujuan & laporan</p>
                                    </div>
                                    <div class="rc-check"><div class="rc-dot"></div></div>
                                </label>
                            </div>
                        </div>
                        @error('role')
                            <p class="fg-err">⚠ {{ $message }}</p>
                        @enderror

                        {{-- 3: Keamanan --}}
                        <p class="sec-lbl">Keamanan Akun</p>

                        <div class="f-row">
                            <div class="fg">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password"
                                       required autocomplete="new-password"
                                       placeholder="Min. 8 karakter">
                                <p class="fg-hint">Kombinasi huruf, angka & simbol</p>
                                @error('password')
                                    <p class="fg-err">⚠ {{ $message }}</p>
                                @enderror
                            </div>
                            <div class="fg">
                                <label for="password_confirmation">Konfirmasi Password</label>
                                <input type="password" id="password_confirmation"
                                       name="password_confirmation" required
                                       placeholder="Ulangi password">
                                <p class="fg-hint">Harus sama dengan password di atas</p>
                                @error('password_confirmation')
                                    <p class="fg-err">⚠ {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="fc-foot">
                        <p class="fc-foot-hint">* Semua field wajib diisi</p>
                        <button type="submit" class="save-btn">
                            <x-heroicon-o-check class="w-4 h-4" />
                            Simpan User
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>