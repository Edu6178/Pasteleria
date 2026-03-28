<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura #{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }} - Tulipanes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reglas para que a la hora de imprimir no salga el botón ni fondos grises */
        @media print {
            .no-print { display: none !important; }
            body { background-color: white !important; padding: 0 !important; }
            .print-shadow-none { box-shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-10 font-sans text-gray-800">
    
    <!-- Botón de regreso rápido -->
    <div class="max-w-3xl mx-auto mb-6 no-print">
        <a href="{{ route('cliente.compras') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-pink-500 font-bold transition-colors">
            <i class="fas fa-arrow-left"></i> Volver a Mis Compras
        </a>
    </div>

    <!-- Contenedor Principal de la Factura -->
    <div class="max-w-3xl mx-auto bg-white p-10 md:p-16 shadow-xl rounded-[2rem] border border-gray-100 print-shadow-none relative overflow-hidden">
        
        <!-- Decoración de fondo -->
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-pink-50 rounded-full opacity-50 pointer-events-none no-print"></div>

        <!-- Encabezado -->
        <div class="flex justify-between items-start mb-16 relative z-10">
            <div>
                <h1 class="text-4xl font-black text-pink-500 tracking-tighter">Tulipanes</h1>
                <p class="text-[10px] text-gray-400 font-bold tracking-[0.2em] uppercase mt-1">Pastelería Artesanal</p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-bold text-gray-800">FACTURA</h2>
                <p class="text-pink-500 font-mono font-bold mt-1 text-lg">#{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p class="text-xs text-gray-400 mt-2 uppercase font-bold tracking-widest">{{ \Carbon\Carbon::parse($pedido->fecha)->format('d M, Y') }}</p>
            </div>
        </div>

        <!-- Datos del Cliente y Envío -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-12 border-y border-pink-50 py-10 relative z-10">
            <div>
                <p class="text-[10px] font-black text-pink-400 uppercase tracking-widest mb-3">Facturado a:</p>
                <p class="font-bold text-gray-800 text-lg">{{ $pedido->cliente->persona->nombre ?? auth()->user()->username ?? 'Cliente Tulipanes' }} {{ $pedido->cliente->persona->apellido_p ?? '' }}</p>
                <p class="text-gray-500 text-sm mt-1 flex items-center gap-2">
                    <i class="fas fa-envelope text-pink-300"></i> {{ $pedido->cliente->correo ?? auth()->user()->correo }}
                </p>
            </div>
            <div>
                <p class="text-[10px] font-black text-pink-400 uppercase tracking-widest mb-3">Detalles de Envío y Pago:</p>
                <p class="font-bold text-gray-800">{{ $pedido->direccion->calle ?? 'Domicilio' }} #{{ $pedido->direccion->numero_ext ?? 'S/N' }}</p>
                <p class="text-gray-500 text-sm mt-1">Col. {{ $pedido->direccion->colonia ?? 'Desconocida' }}, CP: {{ $pedido->direccion->codigo_postal ?? '00000' }}</p>
                <p class="text-gray-500 text-sm mt-3 flex items-center gap-2 font-bold">
                    <i class="fas fa-credit-card text-pink-300"></i> Pagado vía: {{ $pedido->metodo_pago }}
                </p>
            </div>
        </div>

        <!-- Tabla de Conceptos -->
        <table class="w-full text-left mb-12 relative z-10">
            <thead>
                <tr class="border-b-2 border-pink-100">
                    <th class="py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Descripción del Pedido</th>
                    <th class="py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-pink-50">
                <tr>
                    <td class="py-6">
                        <p class="font-bold text-gray-800 text-lg">Productos de Repostería Tulipanes</p>
                        <p class="text-xs text-gray-400 mt-1">Pedido consolidado y procesado en sistema.</p>
                    </td>
                    <td class="py-6 text-right font-black text-gray-800 text-lg">
                        ${{ number_format($pedido->total_pago, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Totales -->
        <div class="flex justify-end pt-6 relative z-10">
            <div class="w-64">
                <div class="flex justify-between text-gray-500 mb-3 text-sm">
                    <span>Subtotal</span>
                    <span class="font-bold">${{ number_format($pedido->total_pago, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-500 mb-3 text-sm">
                    <span>Envío</span>
                    <span class="text-green-500 font-bold uppercase tracking-widest text-xs">Gratis</span>
                </div>
                <div class="flex justify-between items-center border-t-2 border-pink-100 pt-5 mt-3">
                    <span class="font-black text-gray-800 text-lg">TOTAL</span>
                    <span class="text-4xl font-black text-pink-500">${{ number_format($pedido->total_pago, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer y Botón -->
        <div class="mt-24 pt-8 border-t border-gray-100 text-center relative z-10">
            <p class="text-xs text-gray-400 italic mb-10">¡Gracias por tu preferencia! El equipo de Tulipanes espera que disfrutes tus postres.</p>
            
            <button onclick="window.print()" class="no-print bg-pink-500 text-white px-10 py-4 rounded-2xl font-bold shadow-xl shadow-pink-200 hover:bg-pink-600 hover:-translate-y-1 transition-all flex items-center gap-3 mx-auto">
                <i class="fas fa-print text-xl"></i> Imprimir Comprobante
            </button>
        </div>

    </div>
</body>
</html>