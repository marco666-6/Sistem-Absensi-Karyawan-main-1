<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $userId = Auth::id();

        // Ambil semua setting
        $settings = Setting::all()->keyBy('key');

        $lokasiKantorLat = $settings['lokasi_kantor_lat']->value ?? null;
        $lokasiKantorLon = $settings['lokasi_kantor_lon']->value ?? null;
        $radiusAbsensi   = $settings['radius_absensi']->value ?? 100;

        /*
        |-----------------------------------------
        | VALIDASI LOKASI (GPS) OPSIONAL
        |-----------------------------------------
        */
        if ($request->location) {
            $coords = explode(',', $request->location);

            if (count($coords) == 2) {
                [$latitude, $longitude] = $coords;

                if ($lokasiKantorLat && $lokasiKantorLon) {
                    $jarak = calculateDistance(
                        $latitude,
                        $longitude,
                        $lokasiKantorLat,
                        $lokasiKantorLon
                    );

                    if ($jarak > $radiusAbsensi) {
                        return Redirect::back()->with(
                            'error',
                            'Anda di luar radius kantor (' . round($jarak) . ' meter)'
                        );
                    }
                }
            }
        }

        /*
        |-----------------------------------------
        | SETTING JAM KERJA
        |-----------------------------------------
        */
        $jamMasuk  = $settings['jam_masuk']->value ?? '08:00:00';
        $jamPulang = $settings['jam_pulang']->value ?? '17:00:00';

        $attendance = Attendance::where('user_id', $userId)
            ->where('attendance_date', $today)
            ->first();

        /*
        |-----------------------------------------
        | ABSEN MASUK
        |-----------------------------------------
        */
        if (!$attendance) {

            $bukaAbsen = Carbon::parse($jamMasuk)->subMinutes(40);

            if ($now->isBefore($bukaAbsen)) {
                return Redirect::back()->with(
                    'error',
                    'Belum waktunya absen masuk. Mulai jam ' . $bukaAbsen->format('H:i')
                );
            }

            Attendance::create([
                'user_id' => $userId,
                'attendance_date' => $today,
                'check_in_time' => $now->toTimeString(),
                'check_in_location' => $request->location,
            ]);

            return Redirect::back()->with('success', 'Absen masuk berhasil');
        }

        /*
        |-----------------------------------------
        | ABSEN PULANG
        |-----------------------------------------
        */
        if ($attendance->check_out_time) {
            return Redirect::back()->with('error', 'Anda sudah absen pulang hari ini');
        }

        if ($now->isBefore(Carbon::parse($jamPulang))) {
            return Redirect::back()->with(
                'error',
                'Belum waktunya absen pulang (Jam ' . $jamPulang . ')'
            );
        }

        $attendance->update([
            'check_out_time' => $now->toTimeString(),
            'check_out_location' => $request->location,
        ]);

        return Redirect::back()->with('success', 'Absen pulang berhasil');
    }
}