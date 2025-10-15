<?php

use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::group(['prefix' => 'mahasiswa'], function () {
    Route::get('/', [MahasiswaController::class, 'index'])->name("mahasiswa.view");
    Route::get('/create', [MahasiswaController::class, 'createView'])->name("mahasiswa.create.view");
    Route::post('/store', [MahasiswaController::class, 'store'])->name("mahasiswa.create");
    Route::delete("/delete/{id}", [MahasiswaController::class, 'destroy'])->name('mahasiswa.delete');
    Route::get('/edit/{id}', [MahasiswaController::class, 'find'])->name('mahasiswa.edit');
});

Route::group(['prefix' => 'mata-kuliah'], function () {
    Route::get('/', [MataKuliahController::class, 'index'])->name('mata_kuliah.view');
    Route::get('/create', [MataKuliahController::class, 'createView'])->name("mata_kuliah.create.view");
    Route::post('/store', [MataKuliahController::class, 'store'])->name("mata_kuliah.create");
    Route::delete("/delete/{id}", [MataKuliahController::class, 'destroy'])->name('mata_kuliah.delete');
    Route::get('/edit/{id}', [MataKuliahController::class, 'find'])->name('mata_kuliah.edit');
});

Route::group(['prefix' => 'dosen'], function () {
    Route::get('/', [DosenController::class, 'index'])->name('dosen.view');
    Route::get('/create', [DosenController::class, 'createView'])->name("dosen.create_view");
    Route::post('/store', [DosenController::class, 'store'])->name("dosen.create");
    Route::delete("/delete/{id}", [DosenController::class, 'destroy'])->name('dosen.delete');
    Route::get('/edit/{id}', [DosenController::class, 'find'])->name('dosen.edit');
});