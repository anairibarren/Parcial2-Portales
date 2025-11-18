<?php

use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Rutas para usuarios autenticados (Clientes y Admins)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard redirige según el role
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return view('client.dashboard'); // Crear esta vista para clientes
        }
    })->name('dashboard');

    // Perfil del usuario (para todos los usuarios)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| Rutas para administradores
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {

    // Panel principal de admin
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    // CRUD de posts (novedades/blog)
    Route::resource('posts', PostController::class);

    // CRUD de servicios
    Route::resource('services', ServiceController::class);

    // Listado de usuarios
    Route::get('users', [UserController::class, 'index'])->name('admin.users');
    Route::get('users/{user}', [UserController::class, 'show'])->name('admin.users.show');

});

// Requerido por Laravel Breeze / Jetstream para login, register, etc.
require __DIR__.'/auth.php';