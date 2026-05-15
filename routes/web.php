<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SettingController;

// Admin Controllers
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\PayrollController as AdminPayrollController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// Atasan Controllers
use App\Http\Controllers\Atasan\LeaveController as AtasanLeaveController;
use App\Http\Controllers\Atasan\OvertimeController as AtasanOvertimeController;

// Karyawan Controllers
use App\Http\Controllers\Karyawan\LeaveController as KaryawanLeaveController;
use App\Http\Controllers\Karyawan\OvertimeController as KaryawanOvertimeController;

// Laporan
use App\Http\Controllers\Laporan\AbsensiController as LaporanAbsensiController;

// Models
use App\Models\User;
use App\Models\Leave;
use App\Models\Overtime;
use App\Models\AuditLog;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match (true) {
        $user->isAdmin() => redirect()->route('admin.dashboard'),
        $user->isAtasan() => redirect()->route('atasan.dashboard'),
        $user->isKaryawan() => redirect()->route('karyawan.dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'totalKaryawan' => User::where('role', 'karyawan')->count(),
                'totalAtasan' => User::where('role', 'atasan')->count(),
                'pendingLeaves' => Leave::where('status', 'pending')->count(),
                'pendingOvertimes' => Overtime::where('status', 'pending')->count(),
                'recentLogs' => AuditLog::with('user')->latest()->take(5)->get(),
            ]);
        })->name('dashboard');

        Route::resource('users', AdminUserController::class);

        Route::get('payroll', [AdminPayrollController::class, 'index'])->name('payroll.index');
        Route::get('payroll/{user}/payslip', [AdminPayrollController::class, 'generatePayslip'])
            ->name('payroll.payslip');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });


    /*
    |--------------------------------------------------------------------------
    | ATASAN (FIX FINAL IMPORTANT)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:atasan')->prefix('atasan')->name('atasan.')->group(function () {

        Route::get('/dashboard', function () {
            return view('atasan.dashboard', [
                'recentLeaves' => Leave::with('user')
                    ->where('status', 'pending')
                    ->latest()
                    ->take(5)
                    ->get(),

                'recentOvertimes' => Overtime::with('user')
                    ->where('status', 'pending')
                    ->latest()
                    ->take(5)
                    ->get(),

                'pendingLeaves' => Leave::where('status', 'pending')->count(),
                'pendingOvertimes' => Overtime::where('status', 'pending')->count(),
            ]);
        })->name('dashboard');

        /*
        IMPORTANT FIX:
        biar parameter route tidak jadi {leaf}
        */
        Route::resource('leaves', AtasanLeaveController::class)
            ->parameters(['leaves' => 'leave']);

        Route::resource('overtime', AtasanOvertimeController::class);
    });


    /*
    |--------------------------------------------------------------------------
    | KARYAWAN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:karyawan')->prefix('karyawan')->name('karyawan.')->group(function () {

        Route::get('/dashboard', function () {

            $todayAttendance = \App\Models\Attendance::where('user_id', auth()->id())
                ->whereDate('attendance_date', now())
                ->first();

            return view('karyawan.dashboard', compact('todayAttendance'));
        })->name('dashboard');

        Route::post('/attendance', [AttendanceController::class, 'store'])
            ->name('attendance.store');

        Route::resource('overtime', KaryawanOvertimeController::class);
        Route::resource('leaves', KaryawanLeaveController::class);
    });


    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,atasan')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('absensi', [LaporanAbsensiController::class, 'index'])
            ->name('absensi.index');
    });
});

require __DIR__.'/auth.php';