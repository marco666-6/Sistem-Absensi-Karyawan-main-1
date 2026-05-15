<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">

            {{-- Judul + Avatar --}}
            <div class="flex items-center gap-4">
                <div style="
                    width: 48px; height: 48px; border-radius: 13px;
                    background: rgba(52,211,153,0.12);
                    border: 1px solid rgba(52,211,153,0.2);
                    display: flex; align-items: center; justify-content: center;
                    font-size: 18px; font-weight: 800; color: #34d399;
                    flex-shrink: 0;
                ">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-xs font-bold tracking-[0.2em] uppercase"
                       style="color: rgba(167,243,208,0.35);">Edit Akun</p>
                    <h2 class="text-2xl font-black tracking-tight mt-0.5" style="color: #f0faf5;">
                        {{ $user->name }}
                    </h2>
                </div>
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

        /* ── Tab Bar ── */
        .fc-tabs {
            display: flex;
            border-bottom: 1px solid rgba(167,243,208,0.08);
            background: rgba(0,0,0,0.12);
            padding: 0 28px;
            gap: 4px;
        }
        .tab {
            display: flex; align-items: center; gap: 7px;
            padding: 14px 4px;
            margin-right: 20px;
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.09em;
            color: rgba(167,243,208,0.25);
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .tab.on { color: #34d399; border-bottom-color: #34d399; }
        .tab-icon {
            width: 18px; height: 18px; border-radius: 5px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(167,243,208,0.07);
        }
        .tab.on .tab-icon {
            background: rgba(52,211,153,0.15);
        }

        /* ── User Meta Bar ── */
        .meta-bar {
            display: flex; align-items: center; gap: 12px;
            padding: 16px 28px;
            border-bottom: 1px solid rgba(167,243,208,0.07);
            background: rgba(167,243,208,0.02);
            flex-wrap: wrap;
        }
        .meta-item {
            display: flex; align-items: center; gap: 6px;
            font-size: 11px; color: rgba(167,243,208,0.35);
        }
        .meta-dot {
            width: 3px; height: 3px; border-radius: 50%;
            background: rgba(167,243,208,0.2);
        }
        .meta-val {
            font-weight: 600; color: rgba(167,243,208,0.55);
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
        .fg input, .fg select {
            font-family: inherit;
            font-size: 13px; font-weight: 500; color: #e8f5ee;
            background: rgba(167,243,208,0.05);
            border: 1px solid rgba(167,243,208,0.13);
            border-radius: 10px; padding: 11px 14px;
            outline: none; width: 100%; box-sizing: border-box;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .fg select option { background: #0d3320; color: #e8f5ee; }
        .fg input:focus, .fg select:focus {
            border-color: rgba(52,211,153,0.4);
            background: rgba(52,211,153,0.05);
            box-shadow: 0 0 0 3px rgba(52,211,153,0.07);
        }
        .fg input::placeholder { color: rgba(167,243,208,0.18); }
        .fg-hint {
            font-size: 10px; color: rgba(167,243,208,0.22);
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
            content: ''; position: absolute; inset: 0;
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
        .ro input:checked + .rc .rc-check { background: #34d399; border-color: #34d399; }
        .rc-dot {
            width: 5px; height: 5px; border-radius: 50%;
            background: #052e16; opacity: 0; transition: opacity 0.15s;
        }
        .ro input:checked + .rc .rc-dot { opacity: 1; }

        /* ── Salary Input Prefix ── */
        .input-prefix-wrap {
            position: relative;
        }
        .input-prefix {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            font-size: 11px; font-weight: 700;
            color: rgba(167,243,208,0.35);
            pointer-events: none;
        }
        .input-prefixed {
            padding-left: 38px !important;
        }

        /* ── Footer ── */
        .fc-foot {
            padding: 18px 28px;
            border-top: 1px solid rgba(167,243,208,0.08);
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(0,0,0,0.1);
            gap: 12px; flex-wrap: wrap;
        }
        .fc-foot-left {
            display: flex; align-items: center; gap: 8px;
        }
        .last-updated {
            font-size: 10px; color: rgba(167,243,208,0.22);
        }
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

                {{-- Tab Bar --}}
                <div class="fc-tabs">
                    <div class="tab on">
                        <div class="tab-icon">
                            <x-heroicon-o-user class="w-3 h-3" style="color:#34d399;" />
                        </div>
                        Profil & Role
                    </div>
                    <div class="tab on">
                        <div class="tab-icon">
                            <x-heroicon-o-banknotes class="w-3 h-3" style="color:#34d399;" />
                        </div>
                        Kompensasi
                    </div>
                </div>

                {{-- Meta Bar --}}
                <div class="meta-bar">
                    <div class="meta-item">
                        <svg style="width:12px;height:12px;color:rgba(167,243,208,0.3)" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="meta-val">{{ $user->email }}</span>
                    </div>
                    <div class="meta-dot"></div>
                    <div class="meta-item">
                        <svg style="width:12px;height:12px;color:rgba(167,243,208,0.3)" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span class="meta-val">{{ ucfirst($user->role) }}</span>
                    </div>
                    <div class="meta-dot"></div>
                    <div class="meta-item">
                        <svg style="width:12px;height:12px;color:rgba(167,243,208,0.3)" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="meta-val">Bergabung {{ $user->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                </div>

                {{-- Form --}}
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="fc-body">

                        {{-- 1: Identitas --}}
                        <p class="sec-lbl">Identitas Pengguna</p>

                        <div class="f-row">
                            <div class="fg">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" id="name" name="name"
                                       value="{{ old('name', $user->name) }}" required autofocus
                                       placeholder="Nama lengkap">
                                @error('name')
                                    <p class="fg-err">⚠ {{ $message }}</p>
                                @enderror
                            </div>
                            <div class="fg">
                                <label for="email">Alamat Email</label>
                                <input type="email" id="email" name="email"
                                       value="{{ old('email', $user->email) }}" required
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
                                       {{ old('role', $user->role) == 'karyawan' ? 'checked' : '' }}>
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
                                       {{ old('role', $user->role) == 'atasan' ? 'checked' : '' }}>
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

                        {{-- 3: Kompensasi --}}
                        <p class="sec-lbl">Kompensasi & Tarif</p>

                        <div class="f-row">
                            <div class="fg">
                                <label for="gaji_pokok">Gaji Pokok</label>
                                <div class="input-prefix-wrap">
                                    <span class="input-prefix">Rp</span>
                                    <input type="number" id="gaji_pokok" name="gaji_pokok"
                                           class="input-prefixed"
                                           value="{{ old('gaji_pokok', $user->gaji_pokok) }}" required
                                           placeholder="0">
                                </div>
                                <p class="fg-hint">Per bulan sebelum potongan</p>
                                @error('gaji_pokok')
                                    <p class="fg-err">⚠ {{ $message }}</p>
                                @enderror
                            </div>
                            <div class="fg">
                                <label for="tarif_lembur_per_jam">Tarif Lembur / Jam</label>
                                <div class="input-prefix-wrap">
                                    <span class="input-prefix">Rp</span>
                                    <input type="number" id="tarif_lembur_per_jam" name="tarif_lembur_per_jam"
                                           class="input-prefixed"
                                           value="{{ old('tarif_lembur_per_jam', $user->tarif_lembur_per_jam) }}" required
                                           placeholder="0">
                                </div>
                                <p class="fg-hint">Dihitung per jam kerja lembur</p>
                                @error('tarif_lembur_per_jam')
                                    <p class="fg-err">⚠ {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="fc-foot">
                        <div class="fc-foot-left">
                            <p class="last-updated">
                                Terakhir diperbarui: {{ $user->updated_at->translatedFormat('d M Y, H:i') }}
                            </p>
                        </div>
                        <button type="submit" class="save-btn">
                            <x-heroicon-o-check class="w-4 h-4" />
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>