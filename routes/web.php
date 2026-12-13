<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/petugas/dashboard', function () {
    return view('petugas.dashboard');
})->name('staff.dashboard');

Route::get('/layar-antrean', function () {
    return view('queue-display');
})->name('queue.display');

Route::redirect('/petugas/antrean', '/petugas/dashboard#antrean')->name('staff.queues');

Route::redirect('/petugas/selesai-diperiksa', '/petugas/dashboard#selesai-diperiksa')->name('staff.completed');

Route::redirect('/petugas/dibatalkan', '/petugas/dashboard#pasien-dibatalkan')->name('staff.cancelled');

Route::redirect('/petugas/jadwal-dokter', '/petugas/dashboard#dokter')->name('staff.doctors');

Route::redirect('/petugas/jam-pelayanan', '/petugas/dashboard#jam-pelayanan')->name('staff.hours');

Route::redirect('/petugas/laporan', '/petugas/dashboard#laporan')->name('staff.reports');
