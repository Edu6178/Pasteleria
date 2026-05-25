<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Pedido;
use App\Models\Cuenta;
use App\Models\Producto;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $cuenta = Auth::user();

        if (!$cuenta) {
            return redirect()->route('login');
        }

        $nombreRol = trim(strtolower($cuenta->rol->nombre_rol));

        // EL CADENERO DE SEGURIDAD PARA EMPLEADOS
        if ($nombreRol === 'empleado' && $cuenta->aprobado == 0) {
            return redirect()->route('pendiente.aprobacion');
        }

        // REDIRECCIÓN EXACTA CON SUS RESPECTIVOS DATOS
        if ($nombreRol === 'admin' || $nombreRol === 'administrador') {

            // --- DATOS PARA EL DASHBOARD DEL ADMIN ---
            $hoy = Carbon::today();

            $ventasHoy = Pedido::whereDate('fecha', $hoy)->whereIn('estado', ['Finalizado', 'Entregado'])->sum('total_pago');

            $pedidosPendientes = Pedido::whereIn('estado', ['Pendiente', 'En proceso', 'En Camino'])->count();

            $clientesTotales = Cuenta::whereHas('rol', function($q) {
                $q->where('nombre_rol', 'LIKE', '%Cliente%');
            })->count();

            $productoEstrella = Producto::orderBy('stock', 'asc')->first();

            $ordenesRecientes = Pedido::with('cliente.persona')->orderBy('fecha', 'desc')->take(5)->get();

            return view('admin.dashboard', compact('ventasHoy', 'pedidosPendientes', 'clientesTotales', 'productoEstrella', 'ordenesRecientes'));

        } elseif ($nombreRol === 'empleado') {

            // Si en el futuro necesitas enviar variables al empleado al iniciar sesión, las pones aquí
            return view('empleado.dashboard');

        } else {

            // --- DATOS PARA EL DASHBOARD DEL CLIENTE ---
            $hora = date('H');
            $saludo = ($hora < 12) ? 'Buenos días' : (($hora < 19) ? 'Buenas tardes' : 'Buenas noches');
            
            $nombreCliente = $cuenta->persona->nombre ?? $cuenta->username ?? 'amante del postre';

            // Consultas del cliente
            try {
                $totalFavoritos = \App\Models\Favorito::where('cuenta_id', $cuenta->id)->count();
                $itemsCarrito = \App\Models\Carrito::where('cuenta_id', $cuenta->id)->sum('cantidad');
                $pedidosActivos = Pedido::where('cuenta_id', $cuenta->id)
                                        ->whereNotIn('estado', ['Entregado', 'Cancelado'])
                                        ->count();
                $ultimosPedidos = Pedido::where('cuenta_id', $cuenta->id)
                                        ->orderBy('fecha', 'desc')
                                        ->take(3)
                                        ->get();
            } catch (\Exception $e) {
                $totalFavoritos = 0; $itemsCarrito = 0; $pedidosActivos = 0; $ultimosPedidos = collect([]);
            }

            return view('cliente.dashboard', compact('saludo', 'nombreCliente', 'totalFavoritos', 'itemsCarrito', 'pedidosActivos', 'ultimosPedidos'));
        }
    }
}