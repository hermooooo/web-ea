<?php

use App\Http\Controllers\AdatbazisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DiagramController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\FooldalController;
use App\Http\Controllers\KapcsolatController;
use App\Http\Controllers\UzenetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FooldalController::class, 'index'])->name('fooldal');
Route::get('/adatbazis', [AdatbazisController::class, 'index'])->name('adatbazis');
Route::get('/kapcsolat', [KapcsolatController::class, 'index'])->name('kapcsolat');
Route::post('/kapcsolat', [KapcsolatController::class, 'store'])->name('kapcsolat.store');
Route::get('/diagram', [DiagramController::class, 'index'])->name('diagram');

Route::middleware('guest')->group(function () {
    Route::get('/bejelentkezes', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/bejelentkezes', [AuthController::class, 'login']);
    Route::get('/regisztracio', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/regisztracio', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/kijelentkezes', [AuthController::class, 'logout'])->name('logout');
    Route::get('/uzenetek', [UzenetController::class, 'index'])->name('uzenetek');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/crud', [FilmController::class, 'index'])->name('filmek.index');
    Route::get('/crud/uj', [FilmController::class, 'create'])->name('filmek.create');
    Route::post('/crud', [FilmController::class, 'store'])->name('filmek.store');
    Route::get('/crud/{id}/szerkesztes', [FilmController::class, 'edit'])->name('filmek.edit');
    Route::put('/crud/{id}', [FilmController::class, 'update'])->name('filmek.update');
    Route::delete('/crud/{id}', [FilmController::class, 'destroy'])->name('filmek.destroy');
});
