<?php

use App\Http\Controllers\AlatOlahragaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InstrukturController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Route untuk User Terautentikasi (Semua Role: Admin & User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Portal / Redirect Utama Bersama
    Route::get('/', function () {
        return redirect()->route('alat-olahraga.index');
    })->name('home');

    // === MODUL INDIVIDU B: RENTAL ALAT OLAHRAGA ===
    Route::get('/alat-olahraga', [AlatOlahragaController::class, 'index'])->name('alat-olahraga.index');

    // Route Khusus Admin: Aksi manipulasi data (create, store, edit, update, destroy)
    Route::middleware('role:admin')->group(function () {
        Route::get('/alat-olahraga/create', [AlatOlahragaController::class, 'create'])->name('alat-olahraga.create');
        Route::post('/alat-olahraga', [AlatOlahragaController::class, 'store'])->name('alat-olahraga.store');
        Route::get('/alat-olahraga/{id}/edit', [AlatOlahragaController::class, 'edit'])->name('alat-olahraga.edit');
        Route::put('/alat-olahraga/{id}', [AlatOlahragaController::class, 'update'])->name('alat-olahraga.update');
        Route::delete('/alat-olahraga/{id}', [AlatOlahragaController::class, 'destroy'])->name('alat-olahraga.destroy');
    });

    Route::get('/alat-olahraga/{id}', [AlatOlahragaController::class, 'show'])->name('alat-olahraga.show')->whereNumber('id');
    // === END MODUL INDIVIDU B: RENTAL ALAT OLAHRAGA ===

    // === MODUL INDIVIDU A: LAPANGAN & AREA ===
    Route::resource('lapangan', LapanganController::class)->only(['index']);
    Route::middleware('role:admin')->group(function () {
        Route::resource('lapangan', LapanganController::class)->except(['index', 'show']);
    });
    Route::resource('lapangan', LapanganController::class)->only(['show']);
    // === END MODUL INDIVIDU A: LAPANGAN & AREA ===

    // === ROUTE FALLBACK / PLACEHOLDER LINTAS MODUL (C, D) ===

    // === MODUL INDIVIDU C: MANAJEMEN PELANGGAN & MEMBER ===
    Route::middleware('role:admin')->group(function () {
        Route::resource('member', MemberController::class)->except(['index', 'show']);
    });
    Route::resource('member', MemberController::class)->only(['index', 'show']);
    // === END MODUL INDIVIDU C: MANAJEMEN PELANGGAN & MEMBER ===

// === MODUL INDIVIDU D: INSTRUKTUR & COACH ===
    Route::resource('instruktur', InstrukturController::class);
});
Route::get('/api/lapangan', function () {
    return response()->json([
        'status' => 'success',
        'modul' => 'Individu A - Lapangan & Area',
        'data' => \App\Models\Lapangan::all(),
    ]);
});

// Endpoint API untuk praktikum deployment (Publik tanpa login)
Route::get('/api/alat-olahraga', function () {
    return response()->json(\App\Models\AlatOlahraga::all());
    });
Route::get('/api/test-items', function () {
    return \App\Models\Instruktur::all();
});
