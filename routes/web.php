<!-- Katanya ini bagian yang mengatur rute URL pada aplikasi yang kita buat dengan laravel.  -->

<?php

use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function() {
    return view('beranda');
});

Route::get('/login', function() {
    return view('login');
});

Route::get('/mahasiswa', function() {
    return view('mahasiswa');
});

Route::get('halo', function() {
    return "hallooo";
});

Route::get('blog', function() {
    return view('blog');
});

Route::get('/dosen', [DosenController::class, 'index']);


