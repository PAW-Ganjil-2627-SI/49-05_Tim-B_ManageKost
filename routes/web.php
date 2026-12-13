<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniKostController;
use App\Http\Controllers\WilayahController;
use App\Models\Housekeeper;
use App\Models\Inventaris;
use App\Models\Kamar;
use App\Models\PenghuniKost;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/wilayah', [WilayahController::class, 'index']);

    Route::get('/api/penghuniKostData', function () { return PenghuniKost::all(); });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalKamar' => Kamar::count(),
            'totalPenghuni' => PenghuniKost::count(),
            'totalHousekeeper' => Housekeeper::count(),
            'totalInventaris' => Inventaris::count(),
        ]);
    })->name('dashboard');

    Route::middleware('role:admin,operator')->group(function () {
        Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');
        Route::get('/kamar/tambah', [KamarController::class, 'create'])->name('kamar.create');
        Route::post('/kamar', [KamarController::class, 'store'])->name('kamar.store');
        Route::get('/kamar/{id}/edit', [KamarController::class, 'edit'])->name('kamar.edit');
        Route::put('/kamar/{id}', [KamarController::class, 'update'])->name('kamar.update');

        Route::get('/penghuni', [PenghuniKostController::class, 'index'])->name('penghuni.index');
        Route::get('/penghuni/create', [PenghuniKostController::class, 'create'])->name('penghuni.create');
        Route::post('/penghuni', [PenghuniKostController::class, 'store'])->name('penghuni.store');
        Route::get('/penghuni/{penghuni}', [PenghuniKostController::class, 'show'])->name('penghuni.show');
        Route::get('/penghuni/{penghuni}/edit', [PenghuniKostController::class, 'edit'])->name('penghuni.edit');
        Route::match(['put', 'patch'], '/penghuni/{penghuni}', [PenghuniKostController::class, 'update'])->name('penghuni.update');

        Route::resource('housekeeper', HousekeeperController::class)->except(['show', 'destroy']);
        Route::resource('inventaris', InventarisController::class)->except(['show', 'destroy']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::delete('/kamar/{id}', [KamarController::class, 'destroy'])->name('kamar.destroy');
        Route::delete('/penghuni/{penghuni}', [PenghuniKostController::class, 'destroy'])->name('penghuni.destroy');
        Route::delete('/housekeeper/{housekeeper}', [HousekeeperController::class, 'destroy'])->name('housekeeper.destroy');
        Route::delete('/inventaris/{inventari}', [InventarisController::class, 'destroy'])->name('inventaris.destroy');
    });
});
