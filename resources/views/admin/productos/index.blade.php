@extends('layouts.panel')

@section('title', 'Catálogo de Productos - Tulipanes')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Catálogo de Pasteles</h2>
            <p class="text-gray-500 mt-1">Gestiona los productos, precios, fotos y el stock disponible.</p>
        </div>
        <!-- Botón para abrir el Modal -->
        <button onclick="abrirModal('crear')" class="bg-rosa-fuerte text-white px-6 py-3 rounded-2xl font-bold shadow-md shadow-pink-200 hover:bg-rosa-hover transition-all flex items-center gap-2 shrink-0">
            <i class="fas fa-plus-circle"></i> Agregar Pastel
        </button>
    </div>

    <!-- Mensajes de Éxito y Error -->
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

    <!-- BARRA DE BÚSQUEDA Y FILTROS -->
    <div class="bg-white p-4 rounded-3xl shadow-sm border border-pink-50 mb-6 flex flex-col md:flex-row gap-4 items-center">
        <!-- Buscador por Texto -->
        <div class="relative w-full md:w-1/2">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50"></i>
            <input type="text" id="buscadorProductos" onkeyup="filtrarProductos()" placeholder="Buscar por nombre del pastel..." class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700">
        </div>

        <!-- Filtro por Categoría -->
        <div class="relative w-full md:w-1/3">
            <i class="fas fa-filter absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50 z-10"></i>
            <select id="filtroCategoria" onchange="filtrarProductos()" class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700 appearance-none cursor-pointer relative z-0">
                <option value="todas">Todas las categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ strtolower($cat->tipo_categoria) }}">{{ $cat->tipo_categoria }}</option>
                @endforeach
                <option value="sin categoría">Sin categoría</option>
            </select>
            <!-- Icono de flechita para el select -->
            <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
        </div>
    </div>

    <!-- Tabla de Productos -->
    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg">Foto</th>
                    <th class="px-6 py-4 font-bold">Pastel y Detalles</th>
                    <th class="px-6 py-4 font-bold">Categoría</th>
                    <th class="px-6 py-4 font-bold">Precio</th>
                    <th class="px-6 py-4 font-bold text-center">Stock</th>
                    <th class="px-6 py-4 font-bold text-center rounded-tr-lg">Acciones</th>
                </tr>
                </thead>
                <tbody id="tablaProductos" class="text-sm divide-y divide-pink-50">
                @forelse($productos as $producto)
                    <tr class="hover:bg-fondo-suave/50 transition-colors group item-producto">
                        <td class="px-6 py-4">
                            @if($producto->foto)
                                <img src="{{ asset('storage/' . $producto->foto) }}"
                                     onclick="verFotoEnGrande('{{ asset('storage/' . $producto->foto) }}')"
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($producto->nombre_p) }}&background=FDE2EF&color=E1007E&rounded=true';"
                                     alt="Foto"
                                     class="w-24 h-24 object-cover rounded-2xl shadow-md border-2 border-pink-100 hover:scale-105 transition-transform duration-300 cursor-pointer">
                            @else
                                <div class="w-24 h-24 bg-gray-50 rounded-2xl flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-200">
                                    <i class="fas fa-camera text-2xl mb-1"></i>
                                    <span class="text-[10px] uppercase font-bold">Sin foto</span>
                                </div>
                            @endif
                        </td>
                        <!-- NOMBRE, DESCRIPCIÓN Y PROMOCIONES -->
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-700 nombre-prod">{{ $producto->nombre_p }}</div>
                            @if($producto->descripcion)
                                <div class="text-xs text-gray-400 mt-1 line-clamp-2" title="{{ $producto->descripcion }}">{{ $producto->descripcion }}</div>
                            @endif

                            <!-- Banderitas de Promoción -->
                            @if($producto->promociones && $producto->promociones->isNotEmpty())
                                <div class="mt-2 flex flex-wrap gap-1">
                                    @foreach($producto->promociones as $promo)
                                        <span class="bg-rosa-fuerte text-white px-2 py-0.5 rounded-full text-[10px] font-bold shadow-sm flex items-center gap-1">
                                            <i class="fas fa-tag"></i> {{ $promo->nombre_promo }} (-{{ $promo->descuento }}%)
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 cat-prod" data-categoria="{{ strtolower($producto->categoria ? $producto->categoria->tipo_categoria : 'sin categoría') }}">
                                <span class="bg-rosa-claro text-rosa-fuerte px-3 py-1 rounded-full text-xs font-bold">
                                    {{ $producto->categoria ? $producto->categoria->tipo_categoria : 'Sin categoría' }}
                                </span>
                        </td>
                        <td class="px-6 py-4 font-bold text-green-600">${{ number_format($producto->precio, 2) }}</td>
                        
                        <!-- AQUÍ ESTÁ LA CORRECCIÓN DEL STOCK -->
                        <td class="px-6 py-4 text-center">
                                <span class="inline-block whitespace-nowrap px-3 py-1 rounded-full text-xs font-bold {{ $producto->stock > 5 ? 'bg-blue-100 text-blue-600' : 'bg-red-100 text-red-600' }}">
                                    {{ $producto->stock }} pzas
                                </span>
                        </td>
                        <!-- ================================== -->

                        <td class="px-6 py-4 flex justify-center gap-2">
                            <!-- Botón Editar (Se agregó la descripción a la función) -->
                            <button onclick="abrirModal('editar', {{ $producto->id }}, '{{ addslashes($producto->nombre_p) }}', '{{ addslashes($producto->descripcion ?? '') }}', {{ $producto->precio }}, {{ $producto->stock }}, {{ $producto->categoria_id ?? 'null' }}, '{{ $producto->foto ? asset('storage/' . $producto->foto) : '' }}')" class="w-8 h-8 rounded-xl bg-yellow-100 text-yellow-600 flex items-center justify-center hover:bg-yellow-200 transition-colors shadow-sm">
                                <i class="fas fa-edit"></i>
                            </button>

                            <form action="{{ route('admin.productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este pastel?');">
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
                                <i class="fas fa-cake text-3xl text-rosa-fuerte/50"></i>
                            </div>
                            <p class="font-bold">Aún no hay pasteles en el catálogo.</p>
                            <p class="text-sm mt-1">Da clic en "Agregar Pastel" para comenzar.</p>
                        </td>
                    </tr>
                @endforelse

                <tr id="sinResultados" class="hidden">
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-search-minus text-4xl mb-3 text-gray-300"></i>
                        <p class="font-bold text-lg">No se encontraron pasteles.</p>
                        <p class="text-sm mt-1">Intenta con otro nombre o cambia el filtro de categoría.</p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL POP-UP PARA CREAR/EDITAR -->
    <div id="modalProducto" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl transform scale-95 transition-transform max-h-[90vh] overflow-y-auto" id="modalContent">

            <div class="flex justify-between items-center mb-6 border-b border-pink-50 pb-4">
                <h3 class="font-serif text-2xl font-bold text-gray-800" id="modalTitle">Nuevo Pastel</h3>
                <button onclick="cerrarModal()" class="text-gray-400 hover:text-rosa-fuerte bg-gray-50 hover:bg-rosa-claro w-8 h-8 rounded-full transition-colors flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="formProducto" action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="metodoForm" value="POST">

                <div id="contenedorPrevia" class="hidden flex flex-col items-center mb-4 p-4 bg-rosa-claro/30 rounded-3xl border border-pink-100">
                    <p id="textoPrevia" class="text-xs font-bold text-rosa-fuerte uppercase tracking-widest mb-3">Vista Previa</p>
                    <img id="imgPrevia" src="" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Error&background=FDE2EF&color=E1007E&rounded=true';" alt="Previsualización" class="w-32 h-32 object-cover rounded-2xl shadow-md border-4 border-white">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Subir Foto (Opcional)</label>
                    <input type="file" name="foto" id="inputFoto" accept="image/*" class="w-full px-4 py-2 rounded-2xl bg-fondo-suave border border-pink-100 text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-rosa-claro file:text-rosa-fuerte hover:file:bg-pink-200 transition-colors">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nombre del Pastel</label>
                    <input type="text" name="nombre_p" id="inputNombre" required placeholder="Ej. Pastel de Trufa" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors">
                </div>

                <!-- NUEVO: Campo de Descripción -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Descripción (Opcional)</label>
                    <textarea name="descripcion" id="inputDescripcion" rows="2" placeholder="Detalles del pastel..." class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors resize-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Precio ($)</label>
                        <input type="number" step="0.01" name="precio" id="inputPrecio" required placeholder="0.00" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Stock</label>
                        <input type="number" name="stock" id="inputStock" required placeholder="0" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Categoría</label>
                    <select name="categoria_id" id="inputCategoria" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-gray-600">
                        <option value="">Selecciona una categoría...</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->tipo_categoria }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full bg-rosa-fuerte text-white font-bold rounded-2xl px-4 py-3.5 mt-6 hover:bg-rosa-hover transition-colors shadow-md shadow-pink-200">
                    Guardar Pastel
                </button>
            </form>
        </div>
    </div>

    <!-- VISOR DE FOTO EN GRANDE (LIGHTBOX) -->
    <div id="visorFotoGrande" class="fixed inset-0 bg-gray-900/90 backdrop-blur-sm hidden items-center justify-center z-[60] p-4 cursor-pointer" onclick="cerrarVisorFoto()">
        <div class="relative max-w-4xl max-h-[90vh] flex justify-center items-center">
            <button class="absolute -top-4 -right-4 md:-top-6 md:-right-6 bg-rosa-fuerte text-white w-10 h-10 md:w-12 md:h-12 rounded-full hover:bg-rosa-hover flex items-center justify-center shadow-lg transition-transform hover:scale-110 z-10">
                <i class="fas fa-times text-xl"></i>
            </button>
            <img id="imagenGigante" src="" alt="Vista Previa Completa" class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl border-4 border-white cursor-default" onclick="event.stopPropagation()">
        </div>
    </div>

    <!-- SCRIPTS MÁGICOS -->
    <script>
        function filtrarProductos() {
            let textoBusqueda = document.getElementById("buscadorProductos").value.toLowerCase();
            let categoriaFiltro = document.getElementById("filtroCategoria").value.toLowerCase();

            let filas = document.getElementsByClassName("item-producto");
            let msjSinResultados = document.getElementById("sinResultados");
            let encontrados = 0;

            for (let i = 0; i < filas.length; i++) {
                let celdaNombre = filas[i].getElementsByClassName("nombre-prod")[0];
                let celdaCategoria = filas[i].getElementsByClassName("cat-prod")[0];

                if (celdaNombre && celdaCategoria) {
                    let nombre = celdaNombre.textContent || celdaNombre.innerText;
                    let categoria = celdaCategoria.getAttribute("data-categoria");

                    let coincideTexto = nombre.toLowerCase().indexOf(textoBusqueda) > -1;
                    let coincideCategoria = (categoriaFiltro === "todas" || categoria === categoriaFiltro);

                    if (coincideTexto && coincideCategoria) {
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

        const visor = document.getElementById('visorFotoGrande');
        const imgGigante = document.getElementById('imagenGigante');

        function verFotoEnGrande(url) {
            imgGigante.src = url;
            visor.classList.remove('hidden');
            visor.classList.add('flex');
        }

        function cerrarVisorFoto() {
            visor.classList.add('hidden');
            visor.classList.remove('flex');
        }

        const modal = document.getElementById('modalProducto');
        const form = document.getElementById('formProducto');
        const metodo = document.getElementById('metodoForm');
        const titulo = document.getElementById('modalTitle');
        const contenedorPrevia = document.getElementById('contenedorPrevia');
        const imgPrevia = document.getElementById('imgPrevia');
        const textoPrevia = document.getElementById('textoPrevia');
        const inputFoto = document.getElementById('inputFoto');

        inputFoto.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                imgPrevia.src = URL.createObjectURL(file);
                contenedorPrevia.classList.remove('hidden');
                textoPrevia.innerText = "Nueva Foto Seleccionada";
            }
        });

        // Actualizamos abrirModal para que reciba y ponga la descripción
        function abrirModal(modo, id = null, nombre = '', desc = '', precio = '', stock = '', categoria = '', rutaFoto = '') {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            inputFoto.value = "";

            if (modo === 'crear') {
                titulo.innerText = 'Agregar Nuevo Pastel';
                form.action = "{{ route('admin.productos.store') }}";
                metodo.value = 'POST';
                document.getElementById('inputNombre').value = '';
                document.getElementById('inputDescripcion').value = '';
                document.getElementById('inputPrecio').value = '';
                document.getElementById('inputStock').value = '';
                document.getElementById('inputCategoria').value = '';
                contenedorPrevia.classList.add('hidden');
            } else {
                titulo.innerText = 'Editar Pastel';
                form.action = `/admin/productos/${id}`;
                metodo.value = 'PUT';

                document.getElementById('inputNombre').value = nombre;
                document.getElementById('inputDescripcion').value = desc;
                document.getElementById('inputPrecio').value = precio;
                document.getElementById('inputStock').value = stock;
                document.getElementById('inputCategoria').value = categoria !== 'null' ? categoria : '';

                if (rutaFoto !== '') {
                    imgPrevia.src = rutaFoto;
                    textoPrevia.innerText = "Foto Actual";
                    contenedorPrevia.classList.remove('hidden');
                } else {
                    contenedorPrevia.classList.add('hidden');
                }
            }
        }

        function cerrarModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection