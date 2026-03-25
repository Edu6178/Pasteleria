@extends('layouts.panel')

@section('title', 'Promociones - Tulipanes')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Ofertas y Promociones</h2>
            <p class="text-gray-500 mt-1">Elige qué pasteles tendrán descuento y administra tus campañas.</p>
        </div>
        <button onclick="abrirModal('crear')" class="bg-rosa-fuerte text-white px-6 py-3 rounded-2xl font-bold shadow-md shadow-pink-200 hover:bg-rosa-hover transition-all flex items-center gap-2 shrink-0">
            <i class="fas fa-gift"></i> Nueva Promoción
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-2xl mb-6 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-exclamation-triangle text-xl"></i>
                <span class="font-bold">¡Oops! Hubo un problema:</span>
            </div>
            <ul class="list-disc list-inside text-sm ml-6 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Barra de Búsqueda -->
    <div class="bg-white p-4 rounded-3xl shadow-sm border border-pink-50 mb-6 max-w-4xl flex items-center">
        <div class="relative w-full">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50"></i>
            <input type="text" id="buscadorPromos" onkeyup="filtrarPromos()" placeholder="Buscar promoción por nombre..." class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700">
        </div>
    </div>

    <!-- Tabla de Promociones -->
    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg">Campaña</th>
                    <th class="px-6 py-4 font-bold">Descuento</th>
                    <th class="px-6 py-4 font-bold text-center">Productos Aplican</th>
                    <th class="px-6 py-4 font-bold">Vigencia</th>
                    <th class="px-6 py-4 font-bold text-center">Estado</th>
                    <th class="px-6 py-4 font-bold text-center rounded-tr-lg">Acciones</th>
                </tr>
                </thead>
                <tbody id="tablaPromos" class="text-sm divide-y divide-pink-50">
                @forelse($promociones as $promo)
                    <tr class="hover:bg-fondo-suave/50 transition-colors group item-promo">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-rosa-claro text-rosa-fuerte flex items-center justify-center shrink-0 shadow-sm border border-pink-100">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div>
                                    <!-- AQUÍ USAMOS nombre_promo -->
                                    <p class="font-bold text-gray-700 nombre-promo">{{ $promo->nombre_promo }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1.5 rounded-xl font-bold border border-yellow-200 shadow-sm flex items-center gap-1 w-max">
                                    <i class="fas fa-tag text-xs"></i> {{ $promo->descuento }}% OFF
                                </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-bold border border-blue-100">
                                    {{ $promo->productos->count() }} Pasteles
                                </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            <p class="font-bold text-gray-600">{{ \Carbon\Carbon::parse($promo->fecha_inicio)->format('d/m/Y') }}</p>
                            <p class="text-xs">al {{ \Carbon\Carbon::parse($promo->fecha_fin)->format('d/m/Y') }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($promo->estado)
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold border border-green-200">
                                        <i class="fas fa-circle text-[8px] mr-1"></i> Activa
                                    </span>
                            @else
                                <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-xs font-bold border border-gray-200">
                                        <i class="fas fa-circle text-[8px] mr-1"></i> Inactiva
                                    </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 flex justify-center gap-2">
                            <!-- Botón Editar SIN la descripción y con nombre_promo -->
                            <button onclick="abrirModal('editar', {{ $promo->id }}, '{{ addslashes($promo->nombre_promo) }}', {{ $promo->descuento }}, '{{ $promo->fecha_inicio }}', '{{ $promo->fecha_fin }}', {{ $promo->estado }}, '{{ $promo->productos->pluck('id')->toJson() }}')" class="w-8 h-8 rounded-xl bg-yellow-100 text-yellow-600 flex items-center justify-center hover:bg-yellow-200 transition-colors shadow-sm">
                                <i class="fas fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.promociones.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta promoción?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-colors shadow-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr id="filaVacia">
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <div class="bg-fondo-suave w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-gifts text-3xl text-rosa-fuerte/50"></i>
                            </div>
                            <p class="font-bold">Aún no hay promociones creadas.</p>
                            <p class="text-sm mt-1">Da clic en "Nueva Promoción" para iniciar tu primera campaña.</p>
                        </td>
                    </tr>
                @endforelse

                <tr id="sinResultados" class="hidden">
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                        <i class="fas fa-search-minus text-3xl mb-3 text-gray-300"></i>
                        <p class="font-bold">No se encontraron promociones con ese nombre.</p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL POP-UP PARA CREAR/EDITAR -->
    <div id="modalPromo" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <!-- Modal más ancho para dar espacio a los productos -->
        <div class="bg-white rounded-3xl p-8 w-full max-w-2xl shadow-2xl transform scale-95 transition-transform max-h-[95vh] overflow-y-auto" id="modalContent">

            <div class="flex justify-between items-center mb-6 border-b border-pink-50 pb-4">
                <h3 class="font-serif text-2xl font-bold text-gray-800" id="modalTitle">Nueva Promoción</h3>
                <button type="button" onclick="cerrarModal()" class="text-gray-400 hover:text-rosa-fuerte bg-gray-50 hover:bg-rosa-claro w-8 h-8 rounded-full transition-colors flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="formPromo" action="{{ route('admin.promociones.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="metodoForm" value="POST">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- COLUMNA IZQUIERDA (Datos de la Promo) -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nombre de la Campaña</label>
                            <!-- Input con name="nombre_promo" -->
                            <input type="text" name="nombre_promo" id="inputNombre" required placeholder="Ej. Especial Día de las Madres" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Descuento (%)</label>
                                <div class="relative">
                                    <input type="number" name="descuento" id="inputDescNum" required min="1" max="100" placeholder="15" class="w-full pl-4 pr-10 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors">
                                    <i class="fas fa-percent absolute right-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Estado</label>
                                <select name="estado" id="inputEstado" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-gray-600">
                                    <option value="1">🟢 Activa</option>
                                    <option value="0">⚪ Inactiva</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Inicio</label>
                                <input type="date" name="fecha_inicio" id="inputInicio" required class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte text-xs">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Fin</label>
                                <input type="date" name="fecha_fin" id="inputFin" required class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte text-xs">
                            </div>
                        </div>
                    </div>

                    <!-- COLUMNA DERECHA (Checklist de Productos) -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 flex justify-between items-center">
                            <span>Aplica a los Pasteles:</span>
                            <span class="text-xs bg-rosa-claro text-rosa-fuerte px-2 py-1 rounded-md">{{ isset($productos) ? $productos->count() : 0 }} Disponibles</span>
                        </label>

                        <!-- Caja con Scroll para los productos -->
                        <div class="h-64 overflow-y-auto bg-fondo-suave border border-pink-100 rounded-2xl p-4 space-y-3 custom-scrollbar">
                            @if(isset($productos) && count($productos) > 0)
                                @foreach($productos as $prod)
                                    <label class="flex items-center gap-3 cursor-pointer group bg-white p-2 rounded-xl shadow-sm border border-transparent hover:border-pink-200 transition-colors">
                                        <input type="checkbox" name="productos[]" value="{{ $prod->id }}" class="producto-checkbox w-5 h-5 text-rosa-fuerte rounded border-gray-300 focus:ring-rosa-fuerte">
                                        <div class="flex items-center gap-3 w-full">
                                            @if($prod->foto)
                                                <img src="{{ asset('storage/' . $prod->foto) }}" class="w-10 h-10 object-cover rounded-lg border border-pink-50">
                                            @else
                                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                                    <i class="fas fa-camera text-xs"></i>
                                                </div>
                                            @endif
                                            <div class="flex-1">
                                                <p class="text-sm font-bold text-gray-700 group-hover:text-rosa-fuerte transition-colors line-clamp-1">{{ $prod->nombre_p }}</p>
                                                <p class="text-[10px] text-gray-400 font-bold">${{ $prod->precio }}</p>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            @else
                                <p class="text-sm text-gray-500 text-center mt-10">Primero debes agregar pasteles en tu catálogo.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-t border-pink-50 pt-6 mt-4">
                    <button type="submit" class="w-full bg-rosa-fuerte text-white font-bold rounded-2xl px-4 py-3.5 hover:bg-rosa-hover transition-colors shadow-md shadow-pink-200 text-lg">
                        <i class="fas fa-save mr-2"></i> Guardar Promoción
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #FFF5FA; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #FDE2EF; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #E1007E; }
    </style>

    <!-- SCRIPTS MÁGICOS -->
    <script>
        function filtrarPromos() {
            let filtro = document.getElementById("buscadorPromos").value.toLowerCase();
            let filas = document.getElementsByClassName("item-promo");
            let msjSinResultados = document.getElementById("sinResultados");
            let encontrados = 0;

            for (let i = 0; i < filas.length; i++) {
                let celdaNombre = filas[i].getElementsByClassName("nombre-promo")[0];
                if (celdaNombre) {
                    let texto = celdaNombre.textContent || celdaNombre.innerText;
                    if (texto.toLowerCase().indexOf(filtro) > -1) {
                        filas[i].style.display = "";
                        encontrados++;
                    } else {
                        filas[i].style.display = "none";
                    }
                }
            }

            if (encontrados === 0 && filas.length > 0) {
                msjSinResultados.classList.remove("hidden");
            } else {
                msjSinResultados.classList.add("hidden");
            }
        }

        const modal = document.getElementById('modalPromo');
        const form = document.getElementById('formPromo');
        const metodo = document.getElementById('metodoForm');
        const titulo = document.getElementById('modalTitle');

        // La función ya NO recibe la descripción
        function abrirModal(modo, id = null, nombre = '', descuento = '', inicio = '', fin = '', estado = 1, idsProductos = '[]') {
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.querySelectorAll('.producto-checkbox').forEach(cb => cb.checked = false);

            if (modo === 'crear') {
                titulo.innerText = 'Crear Nueva Promoción';
                form.action = "{{ route('admin.promociones.store') }}";
                metodo.value = 'POST';

                document.getElementById('inputNombre').value = '';
                document.getElementById('inputDescNum').value = '';
                document.getElementById('inputInicio').value = '';
                document.getElementById('inputFin').value = '';
                document.getElementById('inputEstado').value = '1';
            } else {
                titulo.innerText = 'Editar Promoción';
                form.action = `/admin/promociones/${id}`;
                metodo.value = 'PUT';

                document.getElementById('inputNombre').value = nombre;
                document.getElementById('inputDescNum').value = descuento;
                document.getElementById('inputInicio').value = inicio;
                document.getElementById('inputFin').value = fin;
                document.getElementById('inputEstado').value = estado;

                try {
                    let ids = JSON.parse(idsProductos);
                    ids.forEach(prodId => {
                        let checkbox = document.querySelector(`.producto-checkbox[value="${prodId}"]`);
                        if(checkbox) checkbox.checked = true;
                    });
                } catch(e) { console.error("Error al parsear productos"); }
            }
        }

        function cerrarModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
