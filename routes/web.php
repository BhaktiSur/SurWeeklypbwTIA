<?php

use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('home', [
        "title" => "Home"
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Surya Bhakti",
        "nim" => "13242520027",
        "prodi" => "S1 Teknologi Informasi",
        "gambar" => "/images/Surya.jpg"
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        "title" => "Contact"
    ]);
});

Route::get('/berita', [BeritaController::class, 'tampilberita']);
Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);

/// retrieve data mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');

/// create data mahasiswa
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');
Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');

/// update data mahasiswa
Route::get('/tampildata/{id}', [MahasiswaController::class, 'getmahasiswa'])->name('editmahasiswa');
Route::post('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])->name('editmahasiswa');

//delete data mahasiswa
Route::get('/deletedata/{id}', [MahasiswaController::class, 'deletedata'])->name('deletedata');
