<?php

use App\Http\Controllers\Admin\CheckinController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\KapalController as AdminKapalController;
use App\Http\Controllers\Admin\ManifestController;
use App\Http\Controllers\Admin\PulauController as AdminPulauController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboardController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

// Webhook Payment Gateway (CSRF dikecualikan di bootstrap/app.php)
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

// Autentikasi (Guest)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Modul Wisatawan & Pemesanan (Authenticated)
Route::middleware('auth')->group(function (): void {
    Route::get('/pesanan', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/checkout/{jadwal}', [BookingController::class, 'checkout'])->name('booking.checkout');
    Route::get('/booking/seats/{jadwal}', [BookingController::class, 'seats'])->name('booking.seats');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

    Route::get('/payment/{kode_booking}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{kode_booking}', [PaymentController::class, 'process'])->name('payment.process');

    Route::get('/ticket/{kode_booking}', [TicketController::class, 'show'])->name('ticket.show');
});

// Modul Admin / Operator Pelabuhan
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('pulau', AdminPulauController::class)->except(['show']);
        Route::resource('kapal', AdminKapalController::class)->except(['show']);
        Route::resource('jadwal', AdminJadwalController::class)->except(['show']);

        Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.index');
        Route::post('/checkin/verify', [CheckinController::class, 'verify'])->name('checkin.verify');

        Route::get('/manifest/{jadwal}', [ManifestController::class, 'show'])->name('manifest.show');
        Route::get('/manifest/{jadwal}/export', [ManifestController::class, 'exportCsv'])->name('manifest.export');
    });

// Modul Pengelola Kapal / Agen
Route::middleware(['auth', 'role:pengelola,admin'])
    ->prefix('pengelola')
    ->name('pengelola.')
    ->group(function (): void {
        Route::get('/', [PengelolaDashboardController::class, 'index'])->name('dashboard');
    });
