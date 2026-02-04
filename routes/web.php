<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\PinjamDetailController;
use App\Http\Controllers\SiswaController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/coba1', function () {
    return "Hello World";
});

Route::get('/blog',[BlogController::class,'home']);
Route::get('/blog/tentang',[BlogController::class,'tentang']);
Route::get('/blog/kontak',[BlogController::class,'kontak']);
Route::get('/formulir/{$nama}',[GuruController::class, 'gurutampil']);
Route::get('/formulir',[GuruController::class, 'formulir']);
Route::post('/formulir/proses',[GuruController::class, 'proses']);

Route::get('/siswa', [SiswaController::class, 'siswa']);
Route::get('/siswa/tambah', [SiswaController::class, 'tambah']);
Route::post('/siswa/tambahaksi', [SiswaController::class, 'tambahaksi']);
Route::get('/siswa/edit/{id}', [SiswaController::class, 'edit']);
Route::post('/siswa/editaksi', [SiswaController::class, 'editaksi']);
Route::get('/siswa/hapus/{id}', [SiswaController::class, 'hapus']);

Route::get('/penulis', [PenulisController::class, 'penulis']);
Route::get('/penulis/tambah', [PenulisController::class, 'tambah']);
Route::post('/penulis/tambahaksi', [PenulisController::class, 'tambahaksi']);
Route::get('/penulis/edit/{id}', [PenulisController::class, 'edit']);
Route::post('/penulis/editaksi', [PenulisController::class, 'editaksi']);
Route::get('/penulis/hapus/{id}', [PenulisController::class, 'hapus']);

Route::get('/penerbit', [PenerbitController::class, 'penerbit']);
Route::get('/penerbit/tambah', [PenerbitController::class, 'tambah']);
Route::post('/penerbit/tambahaksi', [PenerbitController::class, 'tambahaksi']);
Route::get('/penerbit/edit/{id}', [PenerbitController::class, 'edit']);
Route::post('/penerbit/editaksi', [PenerbitController::class, 'editaksi']);
Route::get('/penerbit/hapus/{id}', [PenerbitController::class, 'hapus']);

Route::get('/buku', [BukuController::class, 'buku']);
Route::get('/buku/tambah', [BukuController::class, 'tambah']);
Route::post('/buku/tambahaksi', [BukuController::class, 'tambahaksi']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
Route::post('/buku/editaksi', [BukuController::class, 'editaksi']);
Route::get('/buku/hapus/{id}', [BukuController::class, 'hapus']);

Route::get('/petugas', [PetugasController::class, 'petugas']);
Route::get('/petugas/tambah', [PetugasController::class, 'tambah']);
Route::post('/petugas/tambahaksi', [PetugasController::class, 'tambahaksi']);
Route::get('/petugas/edit/{id}', [PetugasController::class, 'edit']);
Route::post('/petugas/editaksi', [PetugasController::class, 'editaksi']);
Route::get('/petugas/hapus/{id}', [PetugasController::class, 'hapus']);

Route::get('/pinjam', [PinjamController::class, 'pinjam']);
Route::get('/pinjam/tambah', [PinjamController::class, 'tambah']);
Route::post('/pinjam/tambahaksi', [PinjamController::class, 'tambahaksi']);
Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit']);
Route::post('/pinjam/editaksi', [PinjamController::class, 'editaksi']);
Route::get('/pinjam/hapus/{id}', [PinjamController::class, 'hapus']);
