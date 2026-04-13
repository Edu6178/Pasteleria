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

            // Vista por defecto para Clientes
            return view('cliente.dashboard');
        }
    }
}
