<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Cuenta;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * --- 1. RECEPCIÓN DE PEDIDOS ---
     * Esta es la función que te faltaba y por la que salía el error.
     */
    public function indexAceptacion()
    {
        $pedidos = Pedido::with('cliente.persona')
            ->where('estado', 'Pendiente')
            ->orderBy('fecha', 'desc')
            ->get();

        return view('empleado.pedidos.aceptar', compact('pedidos'));
    }

    public function aceptarPedido($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->estado = 'Preparando';
        $pedido->save();

        return back()->with('success', 'Pedido #' . $id . ' aceptado y enviado a Cocina.');
    }

    public function cancelarPedido($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->estado = 'Cancelado';
        $pedido->save();

        return back()->with('error', 'Pedido #' . $id . ' ha sido cancelado.');
    }

    /**
     * --- 2. COCINA / PREPARACIÓN ---
     */
    public function indexEmpleado()
    {
        $pedidos = Pedido::with('cliente.persona')
            ->where('estado', 'Preparando')
            ->orderBy('fecha', 'asc')
            ->get();

        return view('empleado.pedidos.index', compact('pedidos'));
    }

    public function actualizarEstado($id, Request $request)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->estado = $request->nuevo_estado; // "Listo para envío"
        $pedido->save();

        return back()->with('success', '¡Pedido listo para salir a reparto!');
    }

    /**
     * --- 3. LOGÍSTICA Y ENVÍOS ---
     */
    public function envios()
    {
        $envios = Pedido::with(['cliente.persona', 'repartidor.persona'])
            ->whereIn('estado', ['Listo para envío', 'En camino'])
            ->orderBy('fecha', 'asc')
            ->get();

        // Buscamos repartidores (tipo_trabajador_id = 2) que estén disponibles
        $repartidoresLibres = Cuenta::with('persona')
            ->where('rol_id', 2)
            ->where('tipo_trabajador_id', 2) 
            ->where('disponible', 1)
            ->get();

        return view('empleado.envios.index', compact('envios', 'repartidoresLibres'));
    }

    public function asignarEnvio(Request $request, $id)
    {
        $request->validate(['repartidor_id' => 'required']);

        DB::transaction(function () use ($request, $id) {
            $pedido = Pedido::findOrFail($id);
            $pedido->repartidor_id = $request->repartidor_id;
            $pedido->estado = 'En camino';
            $pedido->save();

            $repartidor = Cuenta::findOrFail($request->repartidor_id);
            $repartidor->disponible = 0;
            $repartidor->save();
        });

        return back()->with('success', 'Envío asignado correctamente.');
    }

    public function completarEnvio($id)
    {
        DB::transaction(function () use ($id) {
            $pedido = Pedido::findOrFail($id);
            $pedido->estado = 'Entregado';
            
            if ($pedido->repartidor_id) {
                $repartidor = Cuenta::findOrFail($pedido->repartidor_id);
                $repartidor->disponible = 1;
                $repartidor->save();
            }

            $pedido->save();
        });

        return back()->with('success', '¡Entrega confirmada con éxito!');
    }
}