<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});


// Ruta puente que soluciona el error 404 de Breeze
Route::get('/dashboard', function () {
    if(auth()->user()->email === 'admin@admin.com') {
        return redirect('/admin/dashboard');
    }
    return redirect('/cliente/dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas exclusivas para Administrador
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/espacios', [AdminController::class, 'storeEspacio'])->name('admin.espacios.store');
    Route::put('/admin/espacios/{espacio}', [AdminController::class, 'updateEspacio'])->name('admin.espacios.update');
    Route::patch('/admin/espacios/{espacio}/toggle', [AdminController::class, 'toggleEspacio'])->name('admin.espacios.toggle');
    Route::delete('/admin/espacios/{espacio}', [AdminController::class, 'destroyEspacio'])->name('admin.espacios.destroy');

    // Módulo de reservas globales, reportes y exportación CSV
    Route::get('/admin/reservas', [AdminController::class, 'reservas'])->name('admin.reservas.index');
    Route::patch('/admin/reservas/{reserva}/estado', [AdminController::class, 'updateEstadoReserva'])->name('admin.reservas.estado');
    Route::get('/admin/reportes/exportar', [AdminController::class, 'exportarReporteCsv'])->name('admin.reportes.exportar');
});

// Rutas para Cliente
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cliente/dashboard', [ClienteController::class, 'index'])->name('cliente.dashboard');
    Route::post('/cliente/reservas', [ClienteController::class, 'storeReserva'])->name('cliente.reservas.store');
    Route::delete('/cliente/reservas/{id}', [ClienteController::class, 'cancelReserva'])->name('cliente.reservas.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';