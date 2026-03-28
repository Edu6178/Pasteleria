<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }} - Tulipanes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800 py-10" onload="window.print()">
    
    <div class="max-w-4xl mx-auto bg-white p-12 shadow-sm border border-gray-200">
        
        <!-- Encabezado -->
        <div class="flex justify-between items-end border-b-2 border-pink-500 pb-6 mb-8">
            <div>
                <h1 class="text-3xl font-black text-pink-600 tracking-tighter">Tulipanes</h1>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">Reporte de Ingresos</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-800">{{ $titulo }}</h2>
                <p class="text-sm text-gray-500 mt-1">Generado el: {{ date('d/m/Y') }}</p>
            </div>
        </div>

        <!-- Resumen Financiero -->
        <div class="flex gap-10 mb-10 bg-gray-50 p-6 rounded-xl">
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total de Ventas Exitosas</p>
                <p class="text-3xl font-black text-gray-800">{{ $pedidos->count() }}</p>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Ingresos Brutos</p>
                <p class="text-3xl font-black text-green-600">${{ number_format($totalIngresos, 2) }}</p>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Ticket Promedio</p>
                <p class="text-3xl font-black text-blue-600">${{ $pedidos->count() > 0 ? number_format($totalIngresos / $pedidos->count(), 2) : '0.00' }}</p>
            </div>
        </div>

        <!-- Tabla de Datos -->
        <table class="w-full text-left text-sm mb-10">
            <thead>
                <tr class="border-b-2 border-gray-200 text-gray-500">
                    <th class="py-3 font-bold uppercase text-[10px] tracking-wider">Folio</th>
                    <th class="py-3 font-bold uppercase text-[10px] tracking-wider">Fecha</th>
                    <th class="py-3 font-bold uppercase text-[10px] tracking-wider">Cliente</th>
                    <th class="py-3 font-bold uppercase text-[10px] tracking-wider">Repartidor</th>
                    <th class="py-3 font-bold uppercase text-[10px] tracking-wider text-right">Monto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pedidos as $p)
                <tr>
                    <td class="py-3 font-mono text-gray-500">#{{ str_pad($p->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3">{{ \Carbon\Carbon::parse($p->fecha)->format('d/m/Y') }}</td>
                    <td class="py-3 font-bold">{{ $p->cliente->persona->nombre ?? 'N/A' }}</td>
                    <td class="py-3">{{ $p->repartidor->persona->nombre ?? 'N/A' }}</td>
                    <td class="py-3 text-right font-bold text-gray-800">${{ number_format($p->total_pago, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="py-4 text-right font-black text-gray-800 text-lg">TOTAL RECAUDADO:</td>
                    <td class="py-4 text-right font-black text-pink-600 text-xl">${{ number_format($totalIngresos, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="text-center text-xs text-gray-400 mt-20 no-print">
            <button onclick="window.print()" class="bg-gray-800 text-white px-6 py-2 rounded-lg font-bold hover:bg-black transition-colors">
                Reintentar Impresión / Guardar PDF
            </button>
        </div>
    </div>

</body>
</html>