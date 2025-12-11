<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', 'LeandingPageController@index')->name('landing');

// Berita publik
Route::get('/home/berita', 'LeandingPageController@index_berita')->name('home.berita');
Route::get('/home/berita/{id}', 'LeandingPageController@show_berita')->name('home.berita.show');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Auth::routes();
Route::get('/home', 'HomeController@index')->name('home');

/*
|--------------------------------------------------------------------------
| Data Master (Admin)
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth']], function() {
    Route::resource('profilemadrasah', 'ProfileMadrasahController');

    Route::resource('ekstrakulikuler', 'EkstrakulikulerController');
    Route::get('ekstrakulikuler/{id}/destroy', 'EkstrakulikulerController@destroy')->name('ekstrakulikuler.destroy');

    Route::resource('gurutendik', 'GuruTendikController');
    Route::get('gurutendik/{id}/destroy', 'GuruTendikController@destroy')->name('gurutendik.destroy');

    Route::resource('contact', 'ContactController');

    Route::resource('berita', 'BeritaController');
    Route::get('berita/{id}/destroy', 'BeritaController@destroy')->name('berita.destroy');

    // Data pendaftar (admin only)
    Route::get('/pendaftar', 'PendaftaranController@index')->name('daftar.index');
});

/*
|--------------------------------------------------------------------------
| Informasi Pendaftaran (Admin)
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth']], function() {
    Route::resource('informasipendaftaran', 'InformasiPendaftaranController');
});

/*
|--------------------------------------------------------------------------
| PPDB Online (Publik)
|--------------------------------------------------------------------------
| Bisa diakses tanpa login, navbar public sama dengan welcome page
*/
Route::get('/ppdb', 'PendaftaranController@create')->name('ppdb');
Route::post('/ppdb', 'PendaftaranController@store')->name('ppdb.store');

