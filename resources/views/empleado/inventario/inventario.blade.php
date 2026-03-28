@extends('layouts.panel')

@section('title', 'Inventario - Tulipanes')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="font-serif text-3xl font-bold text-gray-800">Catálogo de Pasteles</h2>
        <p class="text-gray-500 mt-1">Consulta los productos, precios y el stock disponible actual.</p>
    </div>
    <!-- BOTÓN DE 'AGREGAR PASTEL' ELIMINADO PARA SEGURIDAD DEL EMPLEADO -->
</div>

<!-- Barra de Búsqueda y Filtros -->
<div class="bg-white p-4 rounded-3xl shadow-sm border border-pink-50 mb-6 max-w-6xl flex flex-col md:flex-row gap-4">
    <div class="relative w-full md:w-1/2">
        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50"></i>
        <input type="text" id="buscadorProductos" onkeyup="filtrarProductos()" placeholder="Buscar por nombre del pastel..." class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700">
    </div>
    <div class="relative w-full md:w-1/3">
        <i class="fas fa-filter absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50"></i>
        <select id="filtroCategoria" onchange="filtrarProductos()" class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700 appearance-none cursor-pointer">
            <option value="todas">Todas las categorías</option>
            @foreach($categorias as $categoria)
                <option value="{{ strtolower($categoria->tipo_categoria) }}">{{ $categoria->tipo_categoria }}</option>
            @endforeach
        </select>
        <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
    </div>
</div>

<!-- Tabla de Inventario (Solo Lectura) -->
<div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-6xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg w-24">Foto</th>
                    <th class="px-6 py-4 font-bold">Pastel y Detalles</th>
                    <th class="px-6 py-4 font-bold text-center">Categoría</th>
                    <th class="px-6 py-4 font-bold text-center">Precio</th>
                    <th class="px-6 py-4 font-bold text-center rounded-tr-lg">Stock Disponible</th>
                </tr>
            </thead>
            <tbody id="tablaProductos" class="text-sm divide-y divide-pink-50">
                @forelse($productos as $producto)
                    <tr class="hover:bg-fondo-suave/50 transition-colors group item-producto" data-categoria="{{ strtolower($producto->categoria->tipo_categoria ?? '') }}">
                        <td class="px-6 py-4">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-gray-50 border border-gray-100 shadow-sm flex items-center justify-center">
                                @if($producto->foto)
                                    <img src="{{ asset('storage/' . $producto->foto) }}" alt="{{ $producto->nombre_p }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-birthday-cake text-2xl text-gray-300"></i>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-700 text-base nombre-prod">{{ $producto->nombre_p }}</p>
                            <p class="text-xs text-gray-400 mt-1 line-clamp-1 max-w-xs" title="{{ $producto->descripcion }}">{{ $producto->descripcion ?? 'Sin descripción' }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-pink-50 text-rosa-fuerte px-3 py-1 rounded-full text-[11px] font-bold border border-pink-100">
                                {{ $producto->categoria->tipo_categoria ?? 'Sin categoría' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-green-600 text-base">
                            ${{ number_format($producto->precio, 2) }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($producto->stock > 5)
                                <span class="text-gray-600 font-bold bg-gray-100 px-3 py-1 rounded-full text-xs">{{ $producto->stock }} pzas</span>
                            @elseif($producto->stock > 0)
                                <span class="text-yellow-600 font-bold bg-yellow-100 px-3 py-1 rounded-full text-xs border border-yellow-200">{{ $producto->stock }} pzas (Poco)</span>
                            @else
                                <span class="text-red-500 font-bold bg-red-50 px-3 py-1 rounded-full text-xs border border-red-100">Agotado</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr id="filaVacia">
                        <!-- Ajuste a 5 columnas porque quitamos la de acciones -->
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <div class="bg-fondo-suave w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-box-open text-3xl text-gray-300"></i>
                            </div>
                            <p class="font-bold text-lg text-gray-600">No hay productos en el inventario.</p>
                        </td>
                    </tr>
                @endforelse
                
                <tr id="sinResultados" class="hidden">
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                        <i class="fas fa-search-minus text-3xl mb-3 text-gray-300"></i>
                        <p class="font-bold">No se encontraron pasteles con esa búsqueda o filtro.</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Script del Buscador y Filtro -->
<script>
    function filtrarProductos() {
        let filtroTexto = document.getElementById("buscadorProductos").value.toLowerCase();
        let filtroCat = document.getElementById("filtroCategoria").value.toLowerCase();
        let filas = document.getElementsByClassName("item-producto");
        let msjSinResultados = document.getElementById("sinResultados");
        let encontrados = 0;

        for (let i = 0; i < filas.length; i++) {
            let nombre = filas[i].getElementsByClassName("nombre-prod")[0].innerText.toLowerCase();
            let categoria = filas[i].getAttribute("data-categoria");
            
            let coincideTexto = nombre.includes(filtroTexto);
            let coincideCat = (filtroCat === "todas" || categoria === filtroCat);

            if (coincideTexto && coincideCat) {
                filas[i].style.display = "";
                encontrados++;
            } else {
                filas[i].style.display = "none";
            }
        }
        if (encontrados === 0 && filas.length > 0) { 
            msjSinResultados.classList.remove("hidden"); 
        } else { 
            msjSinResultados.classList.add("hidden"); 
        }
    }
</script>
@endsection