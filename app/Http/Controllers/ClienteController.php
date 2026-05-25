<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Carrito;
use App\Models\Pedido;
use App\Models\Favorito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    // ==========================================
    // 1. CATÁLOGO Y PROMOCIONES
    // ==========================================
    public function index()
    {
        $productos = Producto::with(['categoria', 'promociones'])->get();
        $categorias = Categoria::all();
        return view('cliente.catalog.index', compact('productos', 'categorias'));
    }

    public function show($id)
    {
        $producto = Producto::with(['categoria', 'promociones'])->findOrFail($id);
        $relacionados = Producto::where('categoria_id', $producto->categoria_id)
            ->where('id', '!=', $id)
            ->take(4)->get();
        return view('cliente.catalog.show', compact('producto', 'relacionados'));
    }

    public function promociones()
    {
        $productos = Producto::whereHas('promociones', function($q) {
            $q->where('estado', 1);
        })->with('promociones')->get();

        return view('cliente.catalog.promociones', compact('productos'));
    }

    // ==========================================
    // 2. FAVORITOS (WISHLIST)
    // ==========================================
    public function favoritos()
    {
        $favoritos = Favorito::with('producto.categoria')
            ->where('cuenta_id', Auth::id())
            ->get();

        return view('cliente.favoritos.index', compact('favoritos'));
    }

    public function toggleFavorito($producto_id)
    {
        $cuentaId = Auth::id();
        $favorito = Favorito::where('cuenta_id', $cuentaId)
            ->where('producto_id', $producto_id)
            ->first();

        if ($favorito) {
            $favorito->delete();
            return response()->json(['status' => 'removed', 'message' => 'Eliminado de favoritos']);
        } else {
            Favorito::create([
                'cuenta_id' => $cuentaId,
                'producto_id' => $producto_id
            ]);
            return response()->json(['status' => 'added', 'message' => 'Añadido a favoritos']);
        }
    }

    // ==========================================
    // 3. CARRITO DE COMPRAS (CORREGIDO)
    // ==========================================
    public function carrito()
    {
        $items = Carrito::with('producto')->where('cuenta_id', Auth::id())->get();
        $recomendaciones = Producto::inRandomOrder()->take(4)->get();
        return view('cliente.cart.index', compact('items', 'recomendaciones'));
    }

    public function agregarAlCarrito(Request $request, $id)
    {
        $cantidad = $request->input('cantidad', 1);
        $item = Carrito::where('cuenta_id', Auth::id())->where('producto_id', $id)->first();
        $producto = Producto::findOrFail($id);

        $cantidadTotal = $item ? $item->cantidad + $cantidad : $cantidad;

        if ($cantidadTotal > $producto->stock) {
            $enCarrito = $item ? $item->cantidad : 0;
            $msjError = "Stock excedido. Ya tienes {$enCarrito} en tu carrito y solo hay {$producto->stock} en existencia.";

            if ($request->header('X-Fetch-Request') == 'true') {
                return response()->json(['error' => $msjError], 400);
            }

            return back()->with('error', $msjError);
        }

        if ($item) {
            $item->increment('cantidad', $cantidad);
        } else {
            Carrito::create([
                'cuenta_id' => Auth::id(),
                'producto_id' => $id,
                'cantidad' => $cantidad
            ]);
        }

        return back()->with('success', '¡Añadido al carrito!');
    }

    public function eliminarDelCarrito($id)
    {
        Carrito::where('cuenta_id', Auth::id())->where('id', $id)->delete();
        return back()->with('success', 'Producto removido del carrito.');
    }

    // ==========================================
    // 4. MIS DIRECCIONES
    // ==========================================
    public function direcciones()
    {
        $direcciones = DB::table('direcciones_cliente')->where('cuenta_id', Auth::id())->get();
        return view('cliente.direcciones.index', compact('direcciones'));
    }

    public function storeDireccion(Request $request)
    {
        $request->validate([
            'nombre_identificador' => 'required|string|max:50',
            'calle'          => 'required|string|max:100',
            'numero_ext'     => 'required|string|max:10',
            'colonia'        => 'required|string|max:100',
            'codigo_postal'  => 'required|string|max:10',
        ]);

        $esLaPrimera = DB::table('direcciones_cliente')->where('cuenta_id', Auth::id())->count() == 0 ? 1 : 0;

        DB::table('direcciones_cliente')->insert([
            'cuenta_id'            => Auth::id(),
            'nombre_identificador' => $request->nombre_identificador,
            'calle'                => $request->calle,
            'numero_ext'           => $request->numero_ext,
            'colonia'              => $request->colonia,
            'codigo_postal'        => $request->codigo_postal,
            'es_principal'         => $esLaPrimera
        ]);

        return back()->with('success', '¡Dirección guardada exitosamente!');
    }

    public function destroyDireccion($id)
    {
        DB::table('direcciones_cliente')->where('id', $id)->where('cuenta_id', Auth::id())->delete();
        return back()->with('success', 'Dirección eliminada correctamente.');
    }

    // ==========================================
    // 5. CHECKOUT Y FACTURACIÓN
    // ==========================================
    public function checkout()
    {
        $items = Carrito::with('producto')->where('cuenta_id', Auth::id())->get();
        if ($items->isEmpty()) return redirect()->route('cliente.carrito');

        $direcciones = DB::table('direcciones_cliente')->where('cuenta_id', Auth::id())->get();
        return view('cliente.cart.checkout', compact('items', 'direcciones'));
    }

    public function confirmarPedido(Request $request)
    {
        $request->validate([
            'direccion_id' => 'required',
            'metodo_pago' => 'required'
        ]);

        // --- INICIO DE VALIDACIÓN DE SEGURIDAD ---
        if ($request->metodo_pago === 'Tarjeta') {
            $tieneTarjetas = DB::table('tarjetas_cliente')->where('cuenta_id', Auth::id())->exists();
            if (!$tieneTarjetas) {
                return back()->withErrors(['error' => 'No tienes tarjetas registradas para realizar este pago.']);
            }
        }
        // --- FIN DE VALIDACIÓN DE SEGURIDAD ---

        $itemsCarrito = Carrito::with('producto')->where('cuenta_id', Auth::id())->get();
        $total = $itemsCarrito->sum(fn($i) => $i->producto->precio * $i->cantidad);

        DB::transaction(function () use ($request, $total, $itemsCarrito) {
            $pedido = Pedido::create([
                'cuenta_id' => Auth::id(),
                'direccion_id' => $request->direccion_id,
                'fecha' => now(),
                'estado' => 'Pendiente',
                'metodo_pago' => $request->metodo_pago,
                'total_pago' => $total
            ]);

            foreach ($itemsCarrito as $item) {
                $producto = $item->producto;
                $nuevoStock = max(0, $producto->stock - $item->cantidad);
                $producto->update(['stock' => $nuevoStock]);
            }

            Carrito::where('cuenta_id', Auth::id())->delete();
        });

        return redirect()->route('cliente.catalogo.index')->with('success', '¡Pedido realizado con éxito! Prepárate para algo delicioso.');
    }

    public function factura($id)
    {
        $pedido = Pedido::with(['cliente.persona'])->findOrFail($id);
        $pedido->direccion = DB::table('direcciones_cliente')->where('id', $pedido->direccion_id)->first();
        return view('cliente.pedidos.factura', compact('pedido'));
    }

    // ==========================================
    // 6. MIS COMPRAS Y PERFIL
    // ==========================================
    public function compras()
    {
        $pedidos = Pedido::where('cuenta_id', Auth::id())->orderBy('fecha', 'desc')->get();
        return view('cliente.pedidos.index', compact('pedidos'));
    }

    public function perfil()
    {
        $usuario = Auth::user();
        return view('cliente.perfil.index', compact('usuario'));
    }

    public function actualizarPerfil(Request $request)
    {
        $usuario = Auth::user();
        $usuario->username = $request->username;
        $usuario->correo = $request->correo;

        if ($request->filled('password')) {
            $usuario->password = bcrypt($request->password);
        }
        $usuario->save();

        return redirect()->route('cliente.perfil')->with('success', '¡Perfil actualizado!');
    }

    public function metodosPago()
    {
        $tarjetas = DB::table('tarjetas_cliente')->where('cuenta_id', Auth::id())->get();
        return view('cliente.pagos.index', compact('tarjetas'));
    }

    public function storeMetodoPago(Request $request)
    {
        $request->validate([
            'nombre_tarjeta' => 'required|string|max:100',
            'numero_tarjeta' => 'required|string|min:15|max:19',
        ]);

        $numeroLimpio = preg_replace('/\s+/', '', $request->numero_tarjeta);
        $terminacion = substr($numeroLimpio, -4);

        DB::table('tarjetas_cliente')->insert([
            'cuenta_id' => Auth::id(),
            'nombre_tarjeta' => $request->nombre_tarjeta,
            'terminacion' => $terminacion,
            'token_pago' => 'tok_' . \Illuminate\Support\Str::random(24),
        ]);

        return redirect()->route('cliente.metodos_pago')->with('success', '¡Tarjeta agregada con éxito!');
    }

    public function destroyMetodoPago($id)
    {
        DB::table('tarjetas_cliente')->where('id', $id)->where('cuenta_id', Auth::id())->delete();
        return redirect()->route('cliente.metodos_pago')->with('success', 'Tarjeta eliminada de tu cuenta.');
    }
}