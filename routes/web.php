<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/login-publik', function (Request $request) {
    $akun = $request->input('akun', 'Warga Publik');

    return redirect()->route('peta.distribusi')
        ->with('status', "Masuk sebagai Akun Publik ($akun)");
})->name('login.publik.proses');

Route::get('/login-petugas', function () {
    return view('login-petugas');
})->name('login.petugas');

Route::post('/login-petugas/proses', function (Request $request) {
    $role = $request->input('role', 'Admin Posko');
    $email = $request->input('email');

    return redirect()->route('peta.distribusi')
        ->with('status', "Berhasil masuk sebagai $role ($email)");
})->name('login.petugas.proses');

Route::get('/peta-distribusi', function () {
    return view('peta-distribusi');
})->name('peta.distribusi');

Route::get('/input-lapangan', function () {
    return view('input-lapangan');
})->name('input.lapangan');

Route::get('/transparansi-posko', function () {
    return view('transparansi');
})->name('transparansi.posko');

Route::get('/posko/{slug}', function (string $slug) {
    return view('detail-posko', ['slug' => $slug]);
})->name('posko.detail');