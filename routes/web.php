<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Adoptante\SolicitudController;
use App\Http\Controllers\Refugio\MascotaController;
use App\Http\Controllers\Admin\AdminSolicitudController;

// 1. RUTAS PÚBLICAS (Visitante / Invitado)
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/mascota/{id}', [CatalogController::class, 'show'])->name('catalog.show');

// 2. RUTAS DE AUTENTICACIÓN NATIVA
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// 3. RUTAS PROTEGIDAS POR ROL
Route::middleware(['auth'])->group(function () {

    // MÓDULO ADOPTANTE / CLIENTE
    Route::middleware(['role:adoptante'])->prefix('adoptante')->name('adoptante.')->group(function () {
        Route::get('/dashboard', [SolicitudController::class, 'dashboard'])->name('dashboard');
        Route::post('/solicitar/{mascota}', [SolicitudController::class, 'store'])->name('solicitar');
    });

    // MÓDULO REFUGIO
    Route::middleware(['role:refugio'])->prefix('refugio')->name('refugio.')->group(function () {
        Route::get('/dashboard', [MascotaController::class, 'dashboard'])->name('dashboard');
        Route::resource('mascotas', MascotaController::class);
    });

    // MÓDULO ADMINISTRADOR
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminSolicitudController::class, 'dashboard'])->name('dashboard');
        Route::patch('/solicitudes/{solicitud}/estado', [AdminSolicitudController::class, 'updateStatus'])->name('solicitudes.updateStatus');
    });
});