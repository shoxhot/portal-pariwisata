<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::controller(PortalController::class)->group(function () {
    Route::get('/', 'home')->name('portal.home');
    Route::get('/visi-misi', 'visiMisi')->name('portal.visi-misi');
    Route::get('/program-studi', 'programStudi')->name('portal.program-studi');
    Route::get('/fasilitas', 'fasilitas')->name('portal.fasilitas');

    Route::get('/berita', 'beritaIndex')->name('portal.berita.index');
    Route::get('/berita/{slug}', 'beritaShow')->name('portal.berita.show');

    Route::get('/pengumuman', 'pengumumanIndex')->name('portal.pengumuman.index');
    Route::get('/pengumuman/{slug}', 'pengumumanShow')->name('portal.pengumuman.show');

    Route::get('/paket-wisata', 'paketIndex')->name('portal.paket.index');
    Route::get('/paket-wisata/{slug}', 'paketShow')->name('portal.paket.show');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('role:admin,editor')->group(function () {
            Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
        });

        Route::middleware('role:admin')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
        });
    });
