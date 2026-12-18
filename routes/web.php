<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IkanController;
use App\Http\Controllers\Pengelola\KeuanganController;
use App\Http\Controllers\Pembeli\KatalogController as PembeliKatalogController;
use App\Http\Controllers\Pembeli\PesananController as PembeliPesananController;
use App\Http\Controllers\Pembeli\DashboardController as PembeliDashboardController;
use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboardController;
use App\Http\Controllers\Pengelola\IkanController as PengelolaIkanController;
use App\Http\Controllers\Pengelola\NelayanController;
use App\Http\Controllers\Pengelola\PesananController as PengelolaPesananController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PenggunaController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pilih-login', [HomeController::class, 'pilihLogin'])->name('pilih-login');
Route::get('/pilih-peran', [HomeController::class, 'pilihPeran'])->name('pilih-peran');
Route::get('/katalog', [IkanController::class, 'index'])->name('katalog');
Route::get('/ikan/{ikan}', [IkanController::class, 'show'])->name('ikan.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->defaults('role', 'pembeli')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->defaults('role', 'pembeli')->name('login.process');
    Route::get('/login/pengelola', [AuthController::class, 'showLoginPengelola'])->defaults('role', 'pengelola')->name('login.pengelola');
    Route::post('/login/pengelola', [AuthController::class, 'login'])->defaults('role', 'pengelola')->name('login.pengelola.process');
    Route::get('/' . config('admin.login_path'), [AuthController::class, 'showLoginAdmin'])->name('login.admin');
    Route::post('/' . config('admin.login_path'), [AuthController::class, 'login'])->name('login.admin.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/register/verify', [AuthController::class, 'showVerifyRegistrationOtp'])->name('register.otp.show');
    Route::post('/register/verify', [AuthController::class, 'verifyRegistrationOtp'])->name('register.otp.verify');
    Route::post('/register/resend-otp', [AuthController::class, 'resendRegistrationOtp'])->name('register.otp.resend');
    Route::get('/register/success', [AuthController::class, 'showRegisterSuccess'])->name('register.success');
    Route::get('/register/pengelola', [AuthController::class, 'showRegisterPengelola'])->name('register.pengelola');
    Route::post('/register/pengelola', [AuthController::class, 'registerPengelola'])->name('register.pengelola.process');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
Route::middleware('auth')->group(function () {
    Route::get('/profil', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('pembeli')->name('pembeli.')->middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/dashboard', [PembeliDashboardController::class, 'index'])->name('dashboard');
    Route::get('/katalog', [PembeliKatalogController::class, 'index'])->name('katalog');
    Route::get('/pesanan', [PembeliPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/riwayat-pesanan', [PembeliPesananController::class, 'riwayat'])->name('riwayat');
    Route::post('/pesanan', [PembeliPesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{pesanan}', [PembeliPesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/batal', [PembeliPesananController::class, 'cancel'])->name('pesanan.cancel');
    Route::get('/pesanan/{pesanan}/status', [PembeliPesananController::class, 'status'])->name('pesanan.status');
});

Route::prefix('pengelola')->name('pengelola.')->middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/dashboard', [PengelolaDashboardController::class, 'index'])->name('dashboard');
    Route::resource('ikan', PengelolaIkanController::class)->except(['show']);
    Route::get('/nelayan', [NelayanController::class, 'index'])->name('nelayan.index');
    Route::post('/nelayan', [NelayanController::class, 'store'])->name('nelayan.store');
    Route::put('/nelayan/{nelayan}', [NelayanController::class, 'update'])->name('nelayan.update');
    Route::delete('/nelayan/{nelayan}', [NelayanController::class, 'destroy'])->name('nelayan.destroy');
    Route::get('/pesanan', [PengelolaPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PengelolaPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}', [PengelolaPesananController::class, 'update'])->name('pesanan.update');
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/{pengguna}', [PenggunaController::class, 'show'])->name('pengguna.show');
    Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    Route::patch('/pengguna/{pengguna}/setujui', [PenggunaController::class, 'approve'])->name('pengguna.approve');
    Route::patch('/pengguna/{pengguna}/tolak', [PenggunaController::class, 'reject'])->name('pengguna.reject');
    Route::patch('/pengguna/{pengguna}/toggle', [PenggunaController::class, 'toggle'])->name('pengguna.toggle');
});

Route::get('/test-email', function () {
    Mail::raw(
        'Pengujian email dari Sistem Pemasaran Ikan Pesisir Majene berhasil.',
        function ($message) {
            $message->to('tesappdanweb@gmail.com')
                ->subject('Tes Email Ikan Majene');
        }
    );

    return 'Email berhasil dikirim oleh Laravel.';
});