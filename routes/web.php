<?php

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
