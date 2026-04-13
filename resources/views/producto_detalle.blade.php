@extends('layouts.app')

@section('title', $producto->nombre_p . ' - Tulipanes')

@section('content')

    <!-- Migas de pan (Breadcrumbs) -->
    <div class="bg-gray-50 py-4 border-b border-gray-200">
        <div class="container mx-auto px-4 max-w-7xl">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                <a href="{{ route('home') }}" class="hover:text-rosa-fuerte">Inicio</a> 
                <span class="mx-2">/</span> 
                <a href="{{ route('productos') }}" class="hover:text-rosa-fuerte">Tienda</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800">{{ $producto->nombre_p }}</span>
            </p>
        </div>
    </div>

    <!-- Contenedor Principal del Producto -->
    <div class="container mx-auto px-4 py-12 max-w-7xl bg-white min-h-screen">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
            
            <!-- Izquierda: Imagen del Producto -->
            <div class="relative rounded-2xl overflow-hidden bg-gray-50 shadow-md">
                @if($producto->foto)
                    <img src="{{ asset('storage/' . $producto->foto) }}" alt="{{ $producto->nombre_p }}" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-96 flex items-center justify-center">
                        <i class="fas fa-birthday-cake text-8xl text-gray-200"></i>
                    </div>
                @endif
                <div class="absolute top-4 right-4">
                    <button class="w-12 h-12 rounded-full bg-white/80 backdrop-blur-sm text-gray-400 flex items-center justify-center text-xl hover:text-rosa-fuerte hover:bg-white transition-all shadow-sm">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>

            <!-- Derecha: Detalles y Compra -->
            <div class="flex flex-col justify-center">
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-gray-800 mb-2">{{ $producto->nombre_p }}</h1>
                
                <div class="mb-6 border-b border-gray-100 pb-6">
                    <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-1">Desde</p>
                    <p class="font-black text-3xl text-gray-800">${{ number_format($producto->precio, 2) }}</p>
                </div>

                <div class="text-gray-600 mb-8 leading-relaxed">
                    <p>{{ $producto->descripcion ?? 'Si estás buscando un producto que sorprenda desde el primer momento, esta es la elección perfecta. Elaborado con ingredientes de la más alta calidad para garantizar un sabor inolvidable.' }}</p>
                </div>

                <!-- Selectores (Simulados para diseño profesional) -->
                <div class="space-y-4 mb-8">
                    <div>
                        <label class="block text-xs font-bold text-gray-800 uppercase tracking-widest mb-2">Tamaño</label>
                        <select class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-600 focus:outline-none focus:border-rosa-fuerte appearance-none bg-white">
                            <option>Elige una opción</option>
                            <option>Chico (10 - 12 personas)</option>
                            <option>Mediano (20 - 25 personas)</option>
                            <option>Grande (35 - 40 personas)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-800 uppercase tracking-widest mb-2">Sabor</label>
                        <select class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-600 focus:outline-none focus:border-rosa-fuerte appearance-none bg-white">
                            <option>Elige una opción</option>
                            <option>Chocolate Gourmet</option>
                            <option>Vainilla Francesa</option>
                            <option>Fresa Tradicional</option>
                        </select>
                    </div>
                </div>

                <!-- Área de Botones y Cantidad -->
                @auth
                    <!-- SI ESTÁ LOGUEADO: BOTONES FUNCIONALES -->
                    <form action="{{ route('cliente.carrito.agregar', $producto->id) }}" method="POST" class="flex flex-wrap gap-4 items-center mb-8">
                        @csrf
                        <div class="flex items-center border border-gray-300 rounded-lg h-12">
                            <button type="button" class="px-4 text-gray-500 hover:text-rosa-fuerte font-bold">-</button>
                            <input type="number" name="cantidad" value="1" min="1" class="w-12 text-center font-bold text-gray-800 focus:outline-none bg-transparent">
                            <button type="button" class="px-4 text-gray-500 hover:text-rosa-fuerte font-bold">+</button>
                        </div>
                        <button type="submit" class="flex-1 bg-pink-400 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-500 transition-colors tracking-widest text-sm uppercase">
                            Añadir al carrito
                        </button>
                        <button type="button" class="flex-1 bg-[#C15887] text-white font-bold py-3 px-6 rounded-lg hover:bg-[#a64b73] transition-colors tracking-widest text-sm uppercase">
                            Comprar Ahora
                        </button>
                    </form>
                @else
                    <!-- SI ES VISITANTE: BOTONES BLOQUEADOS ABREN EL MODAL -->
                    <div class="flex flex-wrap gap-4 items-center mb-8">
                        <div class="flex items-center border border-gray-300 rounded-lg h-12 opacity-50 cursor-not-allowed bg-gray-50">
                            <button type="button" class="px-4 text-gray-400 font-bold" disabled>-</button>
                            <input type="text" value="1" disabled class="w-12 text-center font-bold text-gray-400 bg-transparent">
                            <button type="button" class="px-4 text-gray-400 font-bold" disabled>+</button>
                        </div>
                        <button onclick="abrirModalAuth()" class="flex-1 bg-pink-400 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-500 transition-colors tracking-widest text-sm uppercase flex items-center justify-center gap-2">
                            <i class="fas fa-lock text-xs"></i> Añadir al carrito
                        </button>
                        <button onclick="abrirModalAuth()" class="flex-1 bg-[#C15887] text-white font-bold py-3 px-6 rounded-lg hover:bg-[#a64b73] transition-colors tracking-widest text-sm uppercase flex items-center justify-center gap-2">
                            <i class="fas fa-lock text-xs"></i> Comprar Ahora
                        </button>
                    </div>
                @endauth

                <!-- Metadatos -->
                <div class="border-t border-gray-100 pt-6 text-sm text-gray-500 space-y-2">
                    <p><span class="font-bold text-gray-800 mr-2">SKU:</span> N/D</p>
                    <p><span class="font-bold text-gray-800 mr-2">Categoría:</span> {{ $producto->categoria->nombre_c ?? 'Pasteles' }}</p>
                    <div class="flex items-center gap-3 mt-4">
                        <a href="#" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte hover:border-rosa-fuerte transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte hover:border-rosa-fuerte transition-colors"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte hover:border-rosa-fuerte transition-colors"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL: INICIA SESIÓN PARA CONTINUAR -->
    <!-- ========================================== -->
    @guest
    <div id="modalAuth" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center backdrop-blur-sm opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform scale-95 transition-transform duration-300" id="modalAuthContent">
            
            <div class="bg-rosa-claro/30 p-8 text-center relative">
                <button onclick="cerrarModalAuth()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-white text-gray-400 hover:text-rosa-fuerte hover:bg-pink-50 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
                <div class="w-20 h-20 bg-white rounded-full mx-auto flex items-center justify-center shadow-md mb-4 text-rosa-fuerte text-3xl">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h3 class="font-serif text-2xl font-bold text-gray-800">¡Casi es tuyo!</h3>
            </div>
            
            <div class="p-8 text-center">
                <p class="text-gray-600 mb-8">Para poder agregar este producto a tu carrito y completar tu compra, necesitas iniciar sesión o crear una cuenta gratis en Tulipanes.</p>
                
                <div class="flex flex-col gap-3">
                    <a href="{{ route('login') }}" class="w-full bg-rosa-fuerte text-white font-bold py-3 rounded-xl hover:bg-pink-600 transition-colors shadow-lg shadow-pink-200">
                        Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}" class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-3 rounded-xl hover:bg-rosa-claro transition-colors">
                        Crear Cuenta Nueva
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalAuth');
        const modalContent = document.getElementById('modalAuthContent');

        function abrirModalAuth() {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalContent.classList.remove('scale-95');
            }, 10);
        }

        function cerrarModalAuth() {
            modal.classList.add('opacity-0');
            modalContent.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                cerrarModalAuth();
            }
        });
    </script>
    @endguest

@endsection