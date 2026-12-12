<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Mahasiswa\TokoController;
use App\Http\Controllers\Mahasiswa\ProfileController;
use App\Http\Controllers\Mahasiswa\ReportController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\SuperAdminController;

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// Route khusus Mahasiswa yang sudah login
Route::middleware(['auth'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    // Halaman Lihat & Edit Data Diri Akun (tetap terbuka agar bisa melengkapi data)
    Route::get('/akun', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/akun', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/akun/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/akun/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

    Route::get('/tags/suggest', [TokoController::class, 'suggestTags'])
        ->name('tags.suggest');
        
    // Route di bawah ini terkunci sampai Nomor WhatsApp diisi
    Route::middleware(['profile.complete'])->group(function () {
        // Dashboard / Katalog Produk
        Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

        // Konfirmasi baca pop-up peringatan dari admin
        Route::post('/warnings/{warning}/acknowledge', [MahasiswaController::class, 'acknowledgeWarning'])->name('warnings.acknowledge');

        // Kelola Toko Saya (Menggunakan TokoController)
        Route::get('/toko-saya', [TokoController::class, 'index'])->name('toko.index');
        Route::get('/toko-saya/tambah', [TokoController::class, 'create'])->name('toko.create');
        Route::post('/toko-saya', [TokoController::class, 'store'])->name('toko.store');
        Route::delete('/toko-saya/{id}', [TokoController::class, 'destroy'])->name('toko.destroy');
        Route::get('/toko-saya/{id}', [TokoController::class, 'show'])->name('toko.show');
        Route::get('/toko-saya/{id}/edit', [TokoController::class, 'edit'])->name('toko.edit');
        Route::put('/toko-saya/{id}', [TokoController::class, 'update'])->name('toko.update');

        // Rute keranjang
        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
        Route::post('/keranjang/tambah/{id}', [CartController::class, 'store'])->name('cart.store');
        Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

        // Kirim Laporan Barang / Pengguna
        Route::post('/laporan', [ReportController::class, 'store'])->name('reports.store');
    });
});

// Route Guest (Login, Google OAuth & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Route Chat Mahasiswa (ikut terkunci sampai profil lengkap)
Route::middleware(['auth', 'profile.complete'])->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('mahasiswa.chat.index');
    Route::get('/chat/poll-inbox', [ChatController::class, 'pollInbox'])->name('mahasiswa.chat.poll-inbox');
    Route::get('/chat/{user}', [ChatController::class, 'show'])
        ->whereNumber('user')
        ->name('mahasiswa.chat.show');
    Route::get('/chat/{user}/poll', [ChatController::class, 'pollMessages'])
        ->whereNumber('user')
        ->name('mahasiswa.chat.poll');
    Route::post('/chat/{user}', [ChatController::class, 'store'])
        ->whereNumber('user')
        ->name('mahasiswa.chat.store');
    Route::delete('/chat/pesan/{message}', [ChatController::class, 'destroy'])
        ->whereNumber('message')
        ->name('mahasiswa.chat.destroy');
});

// Route khusus Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'index'])->name('dashboard');
        Route::match(['post', 'patch'], '/products/{product}/approve', [SuperAdminController::class, 'approve'])->name('products.approve');
        Route::match(['post', 'patch'], '/products/{product}/reject', [SuperAdminController::class, 'reject'])->name('products.reject');
        Route::post('/users/{user}/warn', [SuperAdminController::class, 'warnUser'])->name('users.warn');
        Route::post('/users/{user}/unsuspend', [SuperAdminController::class, 'unsuspendUser'])->name('users.unsuspend');
        Route::post('/users/{user}/message', [SuperAdminController::class, 'sendAdminMessage'])->name('users.message');
        Route::patch('/reports/{report}/resolve', [SuperAdminController::class, 'resolveReport'])->name('reports.resolve');
        Route::get('/reports/live', [SuperAdminController::class, 'liveReports'])->name('reports.live');
    });

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');