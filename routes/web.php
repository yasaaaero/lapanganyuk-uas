<?php

use Illuminate\Support\Facades\Route;
use App\Models\Lapangan;
use App\Http\Controllers\PublicLapanganController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\LapanganController;

Route::get('/', [PublicLapanganController::class, 'index'])
    ->name('home');

Route::get('/lapangan', [PublicLapanganController::class, 'daftar'])
    ->name('lapangan.index');

Route::get('/lapangan/{id}', [PublicLapanganController::class, 'show'])
    ->name('lapangan.show');

Route::get('/about', function () {
    return view('public.about');
})->name('about');

Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

Route::get('/gambar-lapangan/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/lapangan/' . $filename);

    if (!is_file($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('lapangan.gambar');

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
    $totalLapangan = Lapangan::count();
    $lapanganBaik = Lapangan::where('kondisi', 'Baik')->count();
    $lapanganPerbaikan = Lapangan::where('kondisi', 'Perbaikan')->count();
    $lapanganTidakAktif = Lapangan::where('kondisi', 'Tidak Aktif')->count();

    return view('admin.dashboard', compact(
        'totalLapangan',
        'lapanganBaik',
        'lapanganPerbaikan',
        'lapanganTidakAktif'
    ));
})->name('dashboard');

    Route::get('/lapangans/pdf', [LapanganController::class, 'exportPdf'])
        ->name('lapangans.pdf');

    Route::resource('lapangans', LapanganController::class)
        ->except('show');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});