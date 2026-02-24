<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\KeluargaController;
use App\Models\Penduduk;
use App\Models\Keluarga;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    // 🔥 Dashboard Statistik
    Route::get('/dashboard', function () {

        $totalPenduduk = Penduduk::count();
        $totalKeluarga = Keluarga::count();
        $laki = Penduduk::where('jenis_kelamin','L')->count();
        $perempuan = Penduduk::where('jenis_kelamin','P')->count();

        return view('dashboard', compact(
            'totalPenduduk',
            'totalKeluarga',
            'laki',
            'perempuan'
        ));

    })->name('dashboard');

    // 🔥 CRUD Penduduk
    Route::resource('penduduk', PendudukController::class)
        ->except(['destroy']);

    Route::delete('/penduduk/{penduduk}',
        [PendudukController::class,'destroy']
    )->middleware('role:admin')
     ->name('penduduk.destroy');

    // 🔥 CRUD Keluarga
    Route::resource('keluarga', KeluargaController::class);

    // 🔥 Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
