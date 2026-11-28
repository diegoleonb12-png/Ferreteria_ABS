<?php

use App\Http\Controllers\UsuarioRegistroController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [UsuarioRegistroController::class, 'showLogin'])->name('login');
    Route::post('/login', [UsuarioRegistroController::class, 'login']);
    Route::get('/register', [UsuarioRegistroController::class, 'showRegister'])->name('register');
    Route::post('/register', [UsuarioRegistroController::class, 'register']);
    Route::get('/forgot-password', [UsuarioRegistroController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [UsuarioRegistroController::class, 'verifyRecovery'])->name('password.verify');
    Route::get('/reset-password', [UsuarioRegistroController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [UsuarioRegistroController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UsuarioRegistroController::class, 'logout'])->name('logout');
    Route::redirect('/', '/ventas');

    Route::resource('ventas', VentaController::class);
    Route::resource('productos', ProductoController::class)->except('show');

    Route::get('inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::post('inventario/movimientos', [InventarioController::class, 'store'])->name('inventario.movimientos.store');

    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::resource('marcas', MarcaController::class)->except('show');
    Route::resource('presentaciones', PresentacionController::class)->except('show');
    Route::resource('metodos-pago', MetodoPagoController::class)->except('show');

    Route::get('reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
    Route::get('reportes/ventas/excel', [ReporteController::class, 'ventasExcel'])->name('reportes.ventas.excel');
    Route::get('reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');
    Route::get('reportes/factura/{venta}', [ReporteController::class, 'factura'])->name('reportes.factura');
});
