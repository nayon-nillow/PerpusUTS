<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PengarangController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('selamat');
});

Route::get('/', function () {
    return view('awal.index');
});

Route::get('/mhs/show', [\App\Http\Controllers\MahasiswaController::class, 'create']);
Route::get('/mhs/tambah', [\App\Http\Controllers\MahasiswaController::class, 'munculFormTambah']);
Route::get('/mhs/tambah/proses', [\App\Http\Controllers\MahasiswaController::class, 'store']);

Route::get('/mhs/edit/{id}', [\App\Http\Controllers\MahasiswaController::class, 'edit']);
Route::put('/mhs/update/{id}', [\App\Http\Controllers\MahasiswaController::class, 'update']);
Route::delete('/mhs/delete/{id}', [\App\Http\Controllers\MahasiswaController::class, 'delete']);

Route::get('/prodi', [ProdiController::class, 'index']);
Route::post('/prodi/tambah', [ProdiController::class, 'store'])->name('prodi.tambah');
Route::get('/edit/{kode_prodi}', [ProdiController::class, 'edit'])->name('edit-prodi');
Route::post('/prodi/edit-prodi', [ProdiController::class, 'update'])->name('edit-proses');
Route::delete('/delete/{kode_prodi}', [ProdiController::class, 'destroy'])->name('delete');

Route::get('/', [BukuController::class, 'index']);
Route::get('/buku', [BukuController::class, 'dataBuku']);
Route::post('/buku/tambah', [BukuController::class, 'store']);
Route::get('/buku/edit/{kode_buku}', [BukuController::class, 'edit']);
Route::post('/buku/update', [BukuController::class, 'update']);
Route::delete('/buku/delete/{kode_buku}', [BukuController::class, 'destroy']);

Route::get('/pengarang', [PengarangController::class, 'index'])->name('pengarang.index');
Route::get('/pengarang/create', [PengarangController::class, 'create'])->name('pengarang.create');
Route::post('/pengarang', [PengarangController::class, 'store'])->name('pengarang.store');
Route::get('/pengarang/{pengarang}/edit', [PengarangController::class, 'edit'])->name('pengarang.edit');
Route::put('/pengarang/{pengarang}', [PengarangController::class, 'update'])->name('pengarang.update');
Route::delete('/pengarang/{pengarang}', [PengarangController::class, 'destroy'])->name('pengarang.destroy');

use App\Http\Controllers\PeminjamanController;

Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::post('/peminjaman/autocomplete', [PeminjamanController::class, 'aksiAutoComplete'])->name('peminjam.cari');
Route::post('/peminjaman/buku/autocomplete', [PeminjamanController::class, 'getDataBuku'])->name('peminjam.buku');
Route::post('/peminjaman/tambah', [PeminjamanController::class, 'store'])->name('peminjam.tambah');
Route::get('/peminjaman/data', [PeminjamanController::class, 'dataPeminjaman'])->name('peminjaman.data');

use App\Http\Controllers\PengembalianController;

Route::get('/pengembalian', [PengembalianController::class, 'index']);
Route::post('/pengembalian/cari-mhs', [PengembalianController::class, 'cariMahasiswa'])->name('pengembalian.cari');
Route::post('/pengembalian/get-data', [PengembalianController::class, 'getDataPinjam'])->name('pengembalian.data');
Route::post('/pengembalian/proses', [PengembalianController::class, 'prosesKembali'])->name('pengembalian.proses');
