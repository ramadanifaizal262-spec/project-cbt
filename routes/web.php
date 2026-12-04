<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminWorkController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CommentController; // Ditambahkan: komentar
use App\Http\Controllers\ReadingHistoryController; // Ditambahkan: riwayat baca

// BERANDA
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// LOGIN DAN REGISTER
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// USER
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'user'])
        ->name('user.dashboard');

    Route::get('/works', [WorkController::class, 'index'])
        ->name('works.index');

    Route::get('/works/create', [WorkController::class, 'create'])
        ->name('works.create');

    Route::post('/works', [WorkController::class, 'store'])
        ->name('works.store');

    Route::get('/works/{work}/edit', [WorkController::class, 'edit'])
        ->name('works.edit');

    Route::put('/works/{work}', [WorkController::class, 'update'])
        ->name('works.update');

    Route::delete('/works/{work}', [WorkController::class, 'destroy'])
        ->name('works.destroy');

    Route::get('/works/{work}', [WorkController::class, 'show'])
        ->name('works.show');

    //  halaman riwayat baca
    Route::get('/history', [ReadingHistoryController::class, 'index'])
        ->name('history.index');
});

// komentar bisa dilakukan user dan admin
Route::middleware('auth')->group(function () {
    Route::post('/works/{work}/comments', [CommentController::class, 'store'])
        ->name('works.comments.store');

    // Ditambahkan: hapus komentar hanya pemilik komentar
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // Unduh  PDF
    Route::get('/works/{work}/download', [WorkController::class, 'downloadPdf'])
        ->name('works.download');

    // Fitur like
    Route::post('/works/{work}/like', [WorkController::class, 'toggleLike'])
        ->name('works.like');
});

// ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () { //prefix untuk mengagabungkan semua route admin, sehingga tidak perlu menulis 'admin.' di setiap nama route

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::get('/works', [AdminWorkController::class, 'index'])
            ->name('works.index');

        Route::get('/works/export', [AdminWorkController::class, 'export'])
            ->name('works.export');

        Route::get('/works/{work}', [AdminWorkController::class, 'show'])
            ->name('works.show');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
    