<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

#ACESSAR O SITE
Route::get('/', [UserController::class, 'index'])->name('index');

#ACESSAR O PAINEL
Route::get('/dashboard', [UserController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

#ADICIONAR DOCTORES
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/create', [AdminController::class, 'create'])
        ->middleware(['auth', 'admin'])
        ->name('create_doctors');
    Route::post('/store', [AdminController::class, 'storeDoctors'])
        ->middleware(['auth', 'admin'])
        ->name('store_doctors');
});

#ALTERAÇÃO DE REGISTROS DO USER
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
