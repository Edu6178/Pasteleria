<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PromocionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ClienteController;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Cuenta;



/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

// 1. Mostrar vista para pedir el correo
// 1. Mostrar vista para pedir el correo
Route::get('/olvide-mi-contrasena', function () { 
    return view('auth.forgot-password'); 
})->name('password.request');

// 2. Procesar el envío del correo con GMAIL
Route::post('/olvide-mi-contrasena', function (Illuminate\Http\Request $request) { 
    $request->validate(['correo' => 'required|email']);
    $cuenta = Cuenta::where('correo', $request->correo)->first();

    if ($cuenta) {
        $token = Str::random(60);
        
        // Guardamos el token en la base de datos
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $cuenta->correo],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $url = route('password.reset', ['token' => $token, 'correo' => $cuenta->correo]);

        // Enviamos el correo usando el SMTP de EcoValle
        Mail::send('emails.recuperar', ['url' => $url, 'cuenta' => $cuenta], function($message) use ($cuenta) {
            $message->to($cuenta->correo);
            $message->subject('Recuperar contraseña - Pastelería Tulipanes');
        });
    }

    return back()->with('status', 'Hemos enviado un enlace seguro para recuperar tu acceso. Por favor revisa tu bandeja de entrada o la carpeta de spam.'); 
})->name('password.email');

// 3. Mostrar el formulario para escribir la nueva contraseña
Route::get('/restablecer-contrasena/{token}', function ($token, Illuminate\Http\Request $request) {
    return view('auth.reset-password', ['token' => $token, 'correo' => $request->correo]);
})->name('password.reset');

// 4. Guardar la nueva contraseña en la base de datos
Route::post('/restablecer-contrasena', function (Illuminate\Http\Request $request) {
    $request->validate([
        'correo' => 'required|email',
        'password' => 'required|min:8|confirmed',
        'token' => 'required'
    ]);

    $reset = DB::table('password_reset_tokens')->where('email', $request->correo)->first();

    if (!$reset || !Hash::check($request->token, $reset->token)) {
        return back()->withErrors(['correo' => 'El enlace de recuperación es inválido o ha expirado.']);
    }

    // Actualizamos la cuenta
    $cuenta = Cuenta::where('correo', $request->correo)->first();
    $cuenta->password = Hash::make($request->password);
    $cuenta->save();

    // Borramos el token usado
    DB::table('password_reset_tokens')->where('email', $request->correo)->delete();

    // Redirigimos al login con mensaje de éxito (CORREGIDO: Usamos with('success', ...) en lugar de withErrors)
    return redirect()->route('login')->with('success', '¡Tu contraseña ha sido restablecida con éxito! Ya puedes iniciar sesión.')->withInput(['correo' => $request->correo]);
})->name('password.update');


Route::get('/', function () {
    // Buscamos los 4 pasteles para la portada
    $destacados = Producto::with('categoria')->inRandomOrder()->take(4)->get();

    // Se los mandamos a la vista
    return view('welcome', compact('destacados'));
})->name('home');


Route::get('/productos', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Producto::with('categoria');

    if ($request->has('categoria')) {
        $query->where('categoria_id', $request->categoria);
    }

    $productos = $query->get();
    $categorias = \App\Models\Categoria::all();

    // Como tú le llamaste a tu archivo "pasteles.blade.php" en el paso anterior, lo dejamos así:
    return view('pasteles', compact('productos', 'categorias'));
})->name('productos');

Route::get('/producto/{id}', function ($id) {
    $producto = \App\Models\Producto::with('categoria')->findOrFail($id);
    return view('producto_detalle', compact('producto'));
})->name('producto.detalle');

Route::get('/nosotros', function () { return view('nosotros'); })->name('nosotros');
Route::get('/contacto', function () { return view('contacto'); })->name('contacto');

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); })->name('register');
Route::post('/login', [AuthController::class, 'ingresar'])->name('login.post');
Route::post('/register', [AuthController::class, 'registrar'])->name('register.post');
Route::post('/logout', [AuthController::class, 'salir'])->name('logout');

Route::get('/esperando-aprobacion', function () {
    return view('auth.pendiente');
})->name('pendiente.aprobacion');

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Requieren Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard General (Redirige según rol)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ZONA EMPLEADO (ÁREA TÉCNICA)
    |--------------------------------------------------------------------------
    */
    Route::prefix('empleado')->group(function () {

        // Historial de Producción (Excel Mensual)
        Route::get('/produccion', [UserController::class, 'historialProduccion'])->name('empleado.produccion');

        // Inventario Seguro (Solo Lectura)
        Route::get('/inventario', [ProductoController::class, 'inventarioEmpleado'])->name('empleado.inventario');

        // 1. Recepción de Pedidos (Aceptar/Cancelar)
        Route::get('/recepcion', [PedidoController::class, 'indexAceptacion'])->name('empleado.pedidos.recepcion');
        Route::post('/pedidos/{id}/aceptar', [PedidoController::class, 'aceptarPedido'])->name('empleado.pedidos.aceptar');
        Route::post('/pedidos/{id}/cancelar', [PedidoController::class, 'cancelarPedido'])->name('empleado.pedidos.cancelar');

        // 2. Cocina / Preparación
        Route::get('/preparacion', [PedidoController::class, 'indexEmpleado'])->name('empleado.pedidos.index');
        Route::post('/pedidos/{id}/estado', [PedidoController::class, 'actualizarEstado'])->name('empleado.pedidos.estado');

        // 3. Logística y Envíos
        Route::get('/envios', [PedidoController::class, 'envios'])->name('empleado.envios.index');
        Route::post('/envios/{id}/asignar', [PedidoController::class, 'asignarEnvio'])->name('empleado.envios.asignar');
        Route::post('/envios/{id}/completar', [PedidoController::class, 'completarEnvio'])->name('empleado.envios.completar');

        Route::get('/empleado/exportar-excel', [App\Http\Controllers\UserController::class, 'exportarExcel'])->name('empleado.exportar_excel');
    });

    /*
    |--------------------------------------------------------------------------
    | ZONA ADMINISTRADOR
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {

        // CRUD Productos
        Route::get('/productos', [ProductoController::class, 'index'])->name('admin.productos.index');
        Route::post('/productos', [ProductoController::class, 'store'])->name('admin.productos.store');
        Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('admin.productos.update');
        Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('admin.productos.destroy');

        // CRUD Categorías
        Route::get('/categorias', [CategoriaController::class, 'index'])->name('admin.categorias.index');
        Route::post('/categorias', [CategoriaController::class, 'store'])->name('admin.categorias.store');
        Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('admin.categorias.update');
        Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->name('admin.categorias.destroy');

        // CRUD Promociones
        Route::get('/promociones', [PromocionController::class, 'index'])->name('admin.promociones.index');
        Route::post('/promociones', [PromocionController::class, 'store'])->name('admin.promociones.store');
        Route::put('/promociones/{id}', [PromocionController::class, 'update'])->name('admin.promociones.update');
        Route::delete('/promociones/{id}', [PromocionController::class, 'destroy'])->name('admin.promociones.destroy');

        // Gestión de Usuarios (Clientes y Empleados)
        Route::get('/empleados-pendientes', [UserController::class, 'pendientes'])->name('admin.empleados.pendientes');
        Route::post('/aprobar-empleado/{id}', [UserController::class, 'aprobar'])->name('admin.empleados.aprobar');
        Route::delete('/rechazar-empleado/{id}', [UserController::class, 'rechazar'])->name('admin.empleados.rechazar');

        Route::get('/clientes', [UserController::class, 'clientes'])->name('admin.clientes.index');
        Route::get('/empleados', [UserController::class, 'empleados'])->name('admin.empleados.index');
        Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('admin.usuarios.destroy');

        // Perfil y Configuración
        Route::get('/perfil', [AdminController::class, 'perfil'])->name('admin.perfil.index');
        Route::put('/perfil', [AdminController::class, 'perfilUpdate'])->name('admin.perfil.update');
        Route::get('/configuracion', [AdminController::class, 'configuracion'])->name('admin.configuracion.index');
        Route::put('/configuracion', [AdminController::class, 'configuracionUpdate'])->name('admin.configuracion.update');

        Route::get('/admin/pedidos', [App\Http\Controllers\AdminController::class, 'pedidos'])->name('admin.pedidos.index');

        // Rutas para Exportar (Excel y PDF) - Le pasamos 'mes' o 'ano' por la URL
        Route::get('/admin/reportes/excel/{periodo}', [App\Http\Controllers\AdminController::class, 'exportarExcel'])->name('admin.reportes.excel');
        Route::get('/admin/reportes/pdf/{periodo}', [App\Http\Controllers\AdminController::class, 'exportarPdf'])->name('admin.reportes.pdf');
        Route::get('/admin/reportes', [App\Http\Controllers\AdminController::class, 'reportes'])->name('admin.reportes.index');
    });


    Route::prefix('cliente')->group(function () {

        // Catálogo y Detalles
        Route::get('/catalogo', [ClienteController::class, 'index'])->name('cliente.catalogo.index');
        Route::get('/catalogo/{id}', [ClienteController::class, 'show'])->name('cliente.catalogo.show');

        // PROMOCIONES (Nueva)
        Route::get('/promociones', [ClienteController::class, 'promociones'])->name('cliente.promociones');

        // GESTIÓN DEL CARRITO (Aquí están las rutas que faltaban)
        Route::get('/carrito', [ClienteController::class, 'carrito'])->name('cliente.carrito');
        Route::post('/carrito/agregar/{id}', [ClienteController::class, 'agregarAlCarrito'])->name('cliente.carrito.agregar');
        Route::delete('/carrito/eliminar/{id}', [ClienteController::class, 'eliminarDelCarrito'])->name('cliente.carrito.eliminar');

    Route::get('/mis-compras', [App\Http\Controllers\ClienteController::class, 'compras'])->name('cliente.compras');

    // Mis Direcciones
    Route::get('/direcciones', [App\Http\Controllers\ClienteController::class, 'direcciones'])->name('cliente.direcciones');
    Route::post('/direcciones', [App\Http\Controllers\ClienteController::class, 'storeDireccion'])->name('cliente.direcciones.store');
    Route::delete('/direcciones/{id}', [App\Http\Controllers\ClienteController::class, 'destroyDireccion'])->name('cliente.direcciones.destroy');
    // Checkout y Factura (Finalizar compra)
    Route::get('/checkout', [App\Http\Controllers\ClienteController::class, 'checkout'])->name('cliente.checkout');
    Route::post('/pedidos', [App\Http\Controllers\ClienteController::class, 'confirmarPedido'])->name('cliente.pedidos.store');
    Route::get('/pedidos/{id}/factura', [App\Http\Controllers\ClienteController::class, 'factura'])->name('cliente.pedidos.factura');

    // Mi Perfil
        Route::get('/mi-perfil', [App\Http\Controllers\PerfilController::class, 'edit'])->name('perfil.edit');
        Route::put('/mi-perfil', [App\Http\Controllers\PerfilController::class, 'update'])->name('perfil.update');

    // Métodos de Pago
    Route::get('/metodos-pago', [App\Http\Controllers\ClienteController::class, 'metodosPago'])->name('cliente.metodos_pago');
    Route::post('/metodos-pago', [App\Http\Controllers\ClienteController::class, 'storeMetodoPago'])->name('cliente.metodos_pago.store');
    // Agrega esta nueva línea para poder borrarlas:
    Route::delete('/metodos-pago/{id}', [App\Http\Controllers\ClienteController::class, 'destroyMetodoPago'])->name('cliente.metodos_pago.destroy');

    Route::post('/cliente/favoritos/toggle/{id}', [App\Http\Controllers\ClienteController::class, 'toggleFavorito'])->name('cliente.favoritos.toggle');
    Route::get('/cliente/favoritos', [App\Http\Controllers\ClienteController::class, 'favoritos'])->name('cliente.favoritos');


    });
});

