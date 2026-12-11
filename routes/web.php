<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

// Portada pública.
Route::get('/', [MainController::class, 'index'])->name('index');

// login, logout. En esta fase no hay registro, ni recuperación de
// contraseña, ni verificación de correo.
Auth::routes([
    'register' => false,
    'reset'    => false,
    'verify'   => false,
    'confirm'  => false,
]);

// Zona de usuario autenticado.
Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Zona de administración.
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::resource('autor', AutorController::class)->only(['index', 'create', 'store']);
    Route::resource('libro', LibroController::class)->only(['index', 'create', 'store']);
});
