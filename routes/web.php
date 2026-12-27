<?php
// Katanya ini bagian yang mengatur rute URL pada aplikasi yang kita buat dengan laravel.

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MalasngodingController;
use App\Http\Controllers\PegawaiController;
use App\Models\Pengguna;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\DikiController;
use App\Http\Controllers\EnkripsiController;
use App\Http\Controllers\HashController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\TesController;
use App\Http\Controllers\NotifController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\HaloController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('beranda');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa');
});

Route::get('halo', function () {
    return "hallooo";
});

Route::get('blog', function () {
    return view('blog');
});

Route::get('/dosen', [DosenController::class, 'index']);

Route::get('/formulir', [PegawaiController::class, 'formulir']);
Route::post('/formulir/proses', [PegawaiController::class, 'proses']);

Route::get('/blog', [BlogController::class, 'home']);
Route::get('/blog/tentang', [BlogController::class, 'tentang']);
Route::get('/blog/kontak', [BlogController::class, 'kontak']);

Route::get('/tambah-catatan', [CatatanController::class, 'tambahCatatan']);
Route::get('/tambah-catatan/proses', [CatatanController::class, 'proses']);
Route::post('/tambah-catatan/proses', [CatatanController::class, 'storeCatatan']);

//Route Crud Query Builder
// Route::get('/pegawai', [PegawaiController::class, 'index']);
// Route::get('/pegawai/tambah', [PegawaiController::class, 'tambah']);
// Route::post('/pegawai/store', [PegawaiController::class, 'store']);
// Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit']);
// Route::post('/pegawai/update', [PegawaiController::class, 'update']);
// Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'hapus']);
// Route::get('/pegawai/cari', [PegawaiController::class, 'cari']);

Route::get('/input', [MalasngodingController::class, 'input']);
Route::post('/proses', [MalasngodingController::class, 'proses']);
Route::get('/malasngoding/{nama}', [MalasngodingController::class, 'index']);

//Route Crud Eloquent
Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/pegawai/tambah', [PegawaiController::class, 'tambah']);
Route::post('/pegawai/store', [PegawaiController::class, 'store']);
Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit']);
// Route::post('/pegawai/update', [PegawaiController::class, 'update']);
Route::put('/pegawai/update/{id}', [PegawaiController::class, 'update']);
Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'hapus']);

//soft delete
Route::get('/guru', [GuruController::class, 'index']);
Route::get('/guru/hapus/{id}', [GuruController::class, 'hapus']);
Route::get('/guru/trash', [GuruController::class, 'trash']);
Route::get('/guru/kembalikan/{id}', [GuruController::class, 'kembalikan']);
Route::get('/guru/kembalikan_semua', [GuruController::class, 'kembalikan_semua']);
Route::get('/guru/hapus_permanen/{id}', [GuruController::class, 'hapus_permanen']);
Route::get('/guru/hapus_permanen_semua', [GuruController::class, 'hapus_permanen_semua']);

//relasi One To 
Route::get('/pengguna', [PenggunaController::class, 'index']);

//relasi one to many
Route::get('/article', [WebController::class, 'index']);

//relasi many to many
Route::get('/anggota', [DikiController::class, 'index']);

//26. Login dan Register dengan Laravel
// //Tabel users (sudah ada migration bawaan Laravel: id, name, email, password, dll.).
// Route autentikasi (login, register, logout, reset password).
// Controller di folder Auth + halaman dashboard setelah login.
// View Blade di resources/views/auth/.

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//enkripsi
Route::get('/enkripsi', [EnkripsiController::class, 'enkripsi']);
ROute::get('/data', [EnkripsiController::class, 'data']);
Route::get('/data/{data_rahasia}', [EnkripsiController::class, 'dataProses']);

//hash
Route::get('/hash', [HashController::class, 'hash']);
Route::get('/hash/cek', [HashController::class, 'cek']);

//upload
Route::get('/upload', [UploadController::class, 'upload']);
Route::post('/upload/proses', [UploadController::class, 'prosesUpload']);
Route::get('/upload/hapus/{id}', [UploadController::class, 'hapus']);

//session
Route::get('/session/tampil', [TesController::class, 'tampilkanSession']);
Route::get('/session/buat', [TesController::class, 'buatSession']);
Route::get('/session/hapus', [TesController::class, 'hapusSession']);

//Notif
Route::get('/pesan', [NotifController::class, 'index']);
Route::get('/pesan/sukses', [NotifController::class, 'sukses']);
Route::get('/pesan/peringatan', [NotifController::class, 'peringatan']);
Route::get('/pesan/gagal', [NotifController::class, 'gagal']);


//Email pada Laravel
Route::get('/kirimemail', [MalasngodingController::class, 'kirimEmail']);

//
Auth::routes(['verify' => true]);

Route::get('/home', [HomeController::class, 'index'])
    ->name('home')
    ->middleware(['auth', 'verified']);

//laporan pdf
Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/pegawai/cetak_pdf', [PegawaiController::class, 'cetakPdf']);

//LAPORAN (export) EXCEL
Route::get('/siswa', [SiswaController::class, 'index']);
Route::get('/siswa/export_excel', [SiswaController::class, 'exportExcel']);

//Import Excel
Route::get('/siswa', [SiswaController::class, 'index']);
Route::get('/siswa/export_excel', [SiswaController::class, 'exportExcel']);
Route::post('/siswa/import_excel', [SiswaController::class, 'importExcel']);

//
// Default locale dari .env / config
Route::get('/form', function () {
    return view('biodata');
});

// Locale via URL (/id/form atau /en/form) dengan validasi sederhana
Route::get('/{locale}/form', function (string $locale) {
    if (!in_array($locale, ['id', 'en'], true)) {
        abort(404);
    }

    App::setLocale($locale);

    return view('biodata');
});



Route::get('/halo/{nama}', [HaloController::class, 'halo']);
Route::get('/halo', [HaloController::class, 'panggil']);
