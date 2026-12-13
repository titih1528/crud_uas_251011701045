<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [PublikController::class, 'beranda'])->name('beranda');
Route::get('/jadwal', [PublikController::class, 'jadwal'])->name('jadwal');
Route::get('/jadwal/{jadwal}', [PublikController::class, 'detail'])->name('jadwal.detail');
Route::get('/peta', [PublikController::class, 'peta'])->name('peta');
Route::get('/stasiun', [PublikController::class, 'stasiun'])->name('stasiun');
Route::view('/info', 'public.info')->name('info');
Route::view('/kontak', 'public.kontak')->name('kontak');
Route::get('/galeri', [PublikController::class, 'galeri'])->name('galeri');
Route::get('/tentang', [PublikController::class, 'tentang'])->name('tentang');

// Login (sengaja tidak ditautkan di halaman publik, buka lewat /login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [JadwalController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal/pdf', [JadwalController::class, 'pdf'])->name('jadwal.pdf');
    Route::resource('jadwal', JadwalController::class);
});
