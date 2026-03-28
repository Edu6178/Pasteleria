<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmpleadoController extends Controller
{
    // ==========================================
    // 1. NUEVOS PEDIDOS (Donde llegan las ventas nuevas)
    // ==========================================
    public function nuevosPedidos()
    {
        // Busca pedidos que nadie ha tomado aún
        $pedidosNuevos = Pedido::with('cliente.persona', 'direccion')
            ->where('estado', 'Pendiente')
            ->whereNull('repartidor_id')
            ->orderBy('fecha', 'asc')
            ->get();

        return view('empleado.pedidos.nuevos', compact('pedidosNuevos'));
    }

    // El empleado le da clic en "Tomar Pedido"
    public function tomarPedido($id)
    {
        $pedido = Pedido::findOrFail($id);
        
        // Se le asigna a este empleado y pasa a "En proceso"
        $pedido->update([
            'repartidor_id' => Auth::id(),
            'estado' => 'En proceso'
        ]);

        return redirect()->route('empleado.historial')->with('success', '¡Has tomado el pedido exitosamente!');
    }

    // ==========================================
    // 2. MI PRODUCCIÓN (La vista de tu captura de pantalla)
    // ==========================================
    public function historialMensual()
    {
        // Buscamos SOLO los pedidos de este mes que sean de ESTE empleado
        $mesActual = date('m');
        $añoActual = date('Y');

        $pedidos = Pedido::with('cliente.persona')
            ->where('repartidor_id', Auth::id())
            ->whereMonth('fecha', $mesActual)
            ->whereYear('fecha', $añoActual)
            ->orderBy('fecha', 'desc')
            ->get();

        // Contadores para las tarjetas blancas de tu diseño
        $enProceso = $pedidos->where('estado', 'En proceso')->count();
        $finalizados = $pedidos->whereIn('estado', ['Entregado', 'Finalizado'])->count();

        return view('empleado.historial.index', compact('pedidos', 'enProceso', 'finalizados'));
    }

    // ==========================================
    // 3. EXPORTAR A EXCEL (El botón verde de tu captura)
    // ==========================================
    public function exportarExcel()
    {
        // Traemos el historial del empleado
        $pedidos = Pedido::with('cliente.persona')
            ->where('repartidor_id', Auth::id())
            ->whereMonth('fecha', date('m'))
            ->get();

        $nombreArchivo = 'Mi_Produccion_' . date('F_Y') . '.csv';

        // Configuramos la descarga directa
        $encabezados = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$nombreArchivo",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // Escribimos los datos en formato compatible con Excel
        $callback = function() use($pedidos) {
            $archivo = fopen('php://output', 'w');
            
            // Esto asegura que Excel lea los acentos (UTF-8 BOM)
            fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF)); 
            
            // Titulos de las columnas
            fputcsv($archivo, ['Folio', 'Cliente', 'Estado', 'Fecha y Hora', 'Total Cobrado']);

            // Los datos de cada pedido
            foreach ($pedidos as $p) {
                $nombreCliente = $p->cliente && $p->cliente->persona ? $p->cliente->persona->nombre : 'Sin nombre';
                fputcsv($archivo, [
                    $p->id,
                    $nombreCliente,
                    $p->estado,
                    $p->fecha,
                    '$' . number_format($p->total_pago, 2)
                ]);
            }
            fclose($archivo);
        };

        return response()->stream($callback, 200, $encabezados);
    }
}