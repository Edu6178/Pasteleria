<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Páginas públicas
Route::get('/', function () { return view('welcome'); })->name('home');
Route::get('/pasteles', function () { return view('pasteles'); })->name('pasteles');
Route::get('/nosotros', function () { return view('nosotros'); })->name('nosotros');
Route::get('/contacto', function () { return view('contacto'); })->name('contacto');

// Rutas de Login y Registro (Vistas)
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); })->name('register');

// Rutas que procesan los datos del formulario
Route::post('/login', [AuthController::class, 'ingresar'])->name('login.post');
Route::post('/register', [AuthController::class, 'registrar'])->name('register.post');
Route::post('/logout', [AuthController::class, 'salir'])->name('logout');

// RUTA DEL DASHBOARD (Protegida)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD DE PRODUCTOS (Una sola página)
    Route::get('/admin/productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('admin.productos.index');
    Route::post('/admin/productos', [App\Http\Controllers\ProductoController::class, 'store'])->name('admin.productos.store');
    Route::put('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'update'])->name('admin.productos.update');
    Route::delete('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'destroy'])->name('admin.productos.destroy');

    // CRUD DE CATEGORÍAS (¡Lo nuevo!)
    Route::get('/admin/categorias', [App\Http\Controllers\CategoriaController::class, 'index'])->name('admin.categorias.index');
    Route::post('/admin/categorias', [App\Http\Controllers\CategoriaController::class, 'store'])->name('admin.categorias.store');
    Route::put('/admin/categorias/{id}', [App\Http\Controllers\CategoriaController::class, 'update'])->name('admin.categorias.update');
    Route::delete('/admin/categorias/{id}', [App\Http\Controllers\CategoriaController::class, 'destroy'])->name('admin.categorias.destroy');

    // CRUD DE PROMOCIONES
    Route::get('/admin/promociones', [App\Http\Controllers\PromocionController::class, 'index'])->name('admin.promociones.index');
    Route::post('/admin/promociones', [App\Http\Controllers\PromocionController::class, 'store'])->name('admin.promociones.store');
    Route::put('/admin/promociones/{id}', [App\Http\Controllers\PromocionController::class, 'update'])->name('admin.promociones.update');
    Route::delete('/admin/promociones/{id}', [App\Http\Controllers\PromocionController::class, 'destroy'])->name('admin.promociones.destroy');


    Route::get('/admin/empleados-pendientes', [App\Http\Controllers\UserController::class, 'pendientes'])->name('admin.empleados.pendientes');
    Route::post('/admin/aprobar-empleado/{id}', [App\Http\Controllers\UserController::class, 'aprobar'])->name('admin.empleados.aprobar');
    Route::delete('/admin/rechazar-empleado/{id}', [App\Http\Controllers\UserController::class, 'rechazar'])->name('admin.empleados.rechazar');

    Route::get('/admin/clientes', [App\Http\Controllers\UserController::class, 'clientes'])->name('admin.clientes.index');
    Route::get('/admin/empleados', [App\Http\Controllers\UserController::class, 'empleados'])->name('admin.empleados.index');
    Route::delete('/admin/usuarios/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.usuarios.destroy');
});

Route::get('/esperando-aprobacion', function () {
    return view('auth.pendiente');
})->name('pendiente.aprobacion');


