<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan
     */
    public function index()
    {
        // Mengambil semua data setting dari database
        // lalu mengubahnya menjadi array berdasarkan key
        $settings = Setting::all()->keyBy('key');

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Menyimpan atau memperbarui data pengaturan
     */
    public function update(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
        ]);

        // Daftar key pengaturan (tanpa GPS / lokasi)
        $keys = [
            'jam_masuk',
            'jam_pulang',
        ];

        foreach ($keys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key)]
            );
        }

        return Redirect::route('admin.settings.index')
            ->with('status', 'Pengaturan berhasil diperbarui.');
    }
}