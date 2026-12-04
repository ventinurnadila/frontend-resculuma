<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// 1. Halaman Utama (Landing & Login)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Proses Login -> Langsung diarahkan ke Peta & Distribusi
Route::post('/login-petugas', function (Request $request) {
    $role = $request->input('role', 'Petugas Posko');
    $email = $request->input('email');

    return redirect()->route('peta.distribusi')
        ->with('status', "Berhasil masuk sebagai $role ($email)");
})->name('login.proses');

// 3. Halaman Peta & Distribusi
Route::get('/peta-distribusi', function () {
    return view('peta-distribusi');
})->name('peta.distribusi');

// 4. Halaman Input Lapangan
Route::get('/input-lapangan', function () {
    return view('input-lapangan');
})->name('input.lapangan');

// 5. Halaman Transparansi Donasi & Posko Swadaya
Route::get('/transparansi-posko', function () {
    return view('transparansi');
})->name('transparansi.posko');

// 6. Halaman Detail Posko (Logistik & Pengungsi)
Route::get('/posko/{slug}', function (string $slug) {
    return view('detail-posko', ['slug' => $slug]);
})->name('posko.detail');