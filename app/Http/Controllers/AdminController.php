<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Cuenta;
use App\Models\Persona;
use App\Models\Pedido;
use Carbon\Carbon;

class AdminController extends Controller
{
    // ==========================================
    // 1. PERFIL DEL ADMINISTRADOR
    // ==========================================
    public function perfil()
    {
        $cuenta = Auth::user();
        return view('admin.perfil', compact('cuenta'));
    }

    public function perfilUpdate(Request $request)
    {
        $cuenta = Auth::user();
        $persona = $cuenta->persona;

        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_p' => 'required|string|max:50',
            'correo' => 'required|email|unique:cuentas,correo,' . $cuenta->id,
            'password' => 'nullable|min:6|confirmed'
        ]);

        // Actualizar datos de Persona
        $persona->update([
            'nombre' => $request->nombre,
            'apellido_p' => $request->apellido_p,
            'apellido_m' => $request->apellido_m,
            'telefono' => $request->telefono,
        ]);

        // Actualizar datos de Cuenta
        $cuenta->correo = $request->correo;
        if ($request->filled('password')) {
            $cuenta->password = Hash::make($request->password);
        }
        $cuenta->save();

        return back()->with('success', '¡Tu perfil ha sido actualizado correctamente!');
    }

    // ==========================================
    // 2. CONFIGURACIÓN DEL SISTEMA
    // ==========================================
    public function configuracion()
    {
        return view('admin.configuracion');
    }

    public function configuracionUpdate(Request $request)
    {
        // Lógica para guardar ajustes generales en el futuro
        return back()->with('success', 'Ajustes del sistema guardados con éxito.');
    }

    // ==========================================
    // 3. PANEL DE PEDIDOS (ADMIN)
    // ==========================================
    public function pedidos()
    {
        // Traemos todos los pedidos con sus clientes y repartidores para la tabla
        $pedidos = Pedido::with(['cliente.persona', 'repartidor.persona'])->orderBy('fecha', 'desc')->get();
        
        $mesActual = date('m');
        $añoActual = date('Y');

        // Cálculos para las tarjetas de resumen
        $ingresosMes = Pedido::whereMonth('fecha', $mesActual)
            ->whereYear('fecha', $añoActual)
            ->whereIn('estado', ['Finalizado', 'Entregado'])
            ->sum('total_pago');

        $ingresosAnio = Pedido::whereYear('fecha', $añoActual)
            ->whereIn('estado', ['Finalizado', 'Entregado'])
            ->sum('total_pago');

        $totalPedidosMes = Pedido::whereMonth('fecha', $mesActual)
            ->whereYear('fecha', $añoActual)
            ->count();

        return view('admin.pedidos.index', compact('pedidos', 'ingresosMes', 'ingresosAnio', 'totalPedidosMes'));
    }

    // ==========================================
    // 4. SECCIÓN DE REPORTES (Vista de Estadísticas)
    // ==========================================
    // ==========================================
    // SECCIÓN DE REPORTES (GRÁFICAS Y ESTADÍSTICAS)
    // ==========================================
    public function reportes()
    {
        $mesActual = date('m');
        $añoActual = date('Y');

        // 1. Datos para Gráfica de Ventas Mensuales (Últimos 6 meses)
        $ventasMensuales = Pedido::selectRaw('MONTH(fecha) as mes, SUM(total_pago) as total')
            ->whereIn('estado', ['Finalizado', 'Entregado'])
            ->whereYear('fecha', $añoActual)
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        // 2. Datos para Gráfica de Productos más vendidos (Top 5)
        // Nota: Asumimos que tienes una tabla pivote o campo para contar ventas por producto.
        // Si no, lo simularemos con los pedidos totales por ahora para que la gráfica no salga vacía.
        $topProductos = DB::table('productos')
            ->join('carrito', 'productos.id', '=', 'carrito.producto_id')
            ->select('productos.nombre_p', DB::raw('SUM(carrito.cantidad) as total_vendido'))
            ->groupBy('productos.id', 'productos.nombre_p')
            ->orderByDesc('total_vendido')
            ->take(5)
            ->get();

        // 3. Métodos de Pago (Efectivo vs Tarjeta)
        $pagos = Pedido::selectRaw('metodo_pago, COUNT(*) as conteo')
            ->groupBy('metodo_pago')
            ->get();

        // Cálculos rápidos para las tarjetas superiores
        $ingresosMes = Pedido::whereMonth('fecha', $mesActual)->whereYear('fecha', $añoActual)->whereIn('estado', ['Finalizado', 'Entregado'])->sum('total_pago');
        $totalPedidosMes = Pedido::whereMonth('fecha', $mesActual)->whereYear('fecha', $añoActual)->count();
        $ticketPromedio = $totalPedidosMes > 0 ? ($ingresosMes / $totalPedidosMes) : 0;

        return view('admin.reportes.index', compact(
            'ventasMensuales', 
            'topProductos', 
            'pagos', 
            'ingresosMes', 
            'totalPedidosMes', 
            'ticketPromedio'
        ));
    }

    // ==========================================
    // 5. EXPORTAR A EXCEL (CON MATEMÁTICAS)
    // ==========================================
    public function exportarExcel($periodo)
    {
        $query = Pedido::with(['cliente.persona'])->whereIn('estado', ['Finalizado', 'Entregado']);

        if ($periodo == 'mes') {
            $query->whereMonth('fecha', date('m'))->whereYear('fecha', date('Y'));
            $nombreArchivo = 'Reporte_Ventas_Mensual_' . date('m_Y') . '.csv';
        } else {
            $query->whereYear('fecha', date('Y'));
            $nombreArchivo = 'Reporte_Ventas_Anual_' . date('Y') . '.csv';
        }

        $pedidos = $query->orderBy('fecha', 'asc')->get();

        $encabezados = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$nombreArchivo",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($pedidos) {
            $archivo = fopen('php://output', 'w');
            fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM para acentos en Excel
            
            fputcsv($archivo, ['Folio', 'Cliente', 'Fecha de Venta', 'Método de Pago', 'Monto Cobrado']);

            $totalIngresos = 0;
            $cantidadPedidos = 0;

            foreach ($pedidos as $p) {
                $cliente = $p->cliente && $p->cliente->persona ? $p->cliente->persona->nombre : 'Venta General';
                fputcsv($archivo, [
                    '#' . str_pad($p->id, 5, '0', STR_PAD_LEFT),
                    $cliente,
                    Carbon::parse($p->fecha)->format('d/m/Y'),
                    $p->metodo_pago,
                    $p->total_pago
                ]);
                $totalIngresos += $p->total_pago;
                $cantidadPedidos++;
            }

            // Resumen matemático al final del Excel
            fputcsv($archivo, ['', '', '', '', '']); 
            fputcsv($archivo, ['', '', '', 'TOTAL PEDIDOS:', $cantidadPedidos]);
            fputcsv($archivo, ['', '', '', 'INGRESOS TOTALES:', '$' . number_format($totalIngresos, 2)]);
            
            $promedio = $cantidadPedidos > 0 ? ($totalIngresos / $cantidadPedidos) : 0;
            fputcsv($archivo, ['', '', '', 'VENTA PROMEDIO:', '$' . number_format($promedio, 2)]);

            fclose($archivo);
        };

        return response()->stream($callback, 200, $encabezados);
    }

    // ==========================================
    // 6. EXPORTAR A PDF (VISTA IMPRIMIBLE)
    // ==========================================
    public function exportarPdf($periodo)
    {
        $query = Pedido::with(['cliente.persona', 'repartidor.persona'])->whereIn('estado', ['Finalizado', 'Entregado']);

        if ($periodo == 'mes') {
            $query->whereMonth('fecha', date('m'))->whereYear('fecha', date('Y'));
            $titulo = 'Reporte Financiero Mensual - ' . date('F Y');
        } else {
            $query->whereYear('fecha', date('Y'));
            $titulo = 'Reporte Financiero Anual - ' . date('Y');
        }

        $pedidos = $query->orderBy('fecha', 'asc')->get();
        $totalIngresos = $pedidos->sum('total_pago');

        return view('admin.reportes.pdf', compact('pedidos', 'totalIngresos', 'titulo', 'periodo'));
    }



    
}