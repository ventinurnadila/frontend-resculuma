<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/login-publik', function () {
    return redirect()->route('peta.distribusi')->with('status', 'Berhasil masuk ke mode publik.');
})->name('login.publik.proses');

Route::get('/login-petugas', function () {
    return view('login-petugas');
})->name('login.petugas');

Route::post('/login-petugas', function (Request $request) {
    $role = $request->input('role', $request->input('peran'));

    if ($role === 'super_admin' || $role === 'Super Admin') {
        return redirect()->route('superadmin.dashboard');
    }

    return redirect()->route('input.lapangan');
})->name('login.petugas.proses');

Route::get('/super-admin', function () {
    return view('transparansi-posko', ['modePeran' => 'super_admin']);
})->name('superadmin.dashboard');

Route::get('/peta-distribusi', function () {
    return view('peta-distribusi');
})->name('peta.distribusi');

Route::get('/input-lapangan', function () {
    return view('input-lapangan');
})->name('input.lapangan');

Route::get('/redistribusi-logistik', function () {
    return view('redistribusi-logistik');
})->name('redistribusi.logistik');

Route::get('/transparansi-posko', function () {
    return view('transparansi-posko');
})->name('transparansi.posko');

Route::get('/posko/{slug}', function (string $slug) {
    return view('detail-posko', ['slug' => $slug]);
})->name('posko.detail');