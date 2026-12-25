<?php

use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicPortalController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'programs')->name('programs.index');
    Route::get('/program-studi/{slug}', 'programDetail')->name('programs.show');
    Route::get('/fasilitas', 'facilities')->name('facilities.index');
    Route::get('/berita', 'news')->name('news.index');
    Route::get('/berita/{slug}', 'newsDetail')->name('news.show');
    Route::get('/repositori-perangkat-ajar', 'materials')->name('materials.index');
    Route::get('/repositori-perangkat-ajar/{slug}/unduh', 'download')->name('materials.download');
    Route::get('/repositori-perangkat-ajar/{slug}', 'materialDetail')->name('materials.show');
});
