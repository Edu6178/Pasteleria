@extends('layouts.app')

@section('title', 'Inicio - Pastelería Tulipanes')

@section('content')

    @php
        // Identificamos quién está viendo la página de inicio
        $rolInicio = auth()->check() ? strtolower(auth()->user()->rol->nombre_rol ?? '') : 'invitado';
    @endphp

    <!-- Hero Section -->
    <header class="relative h-[85vh] min-h-[500px] flex items-center justify-center text-center px-4" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1559620192-032c4bc4674e?q=80&w=2029&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="relative z-10 text-white max-w-4xl mx-auto">
            <span class="font-script text-5xl md:text-7xl mb-4 text-rosa-claro drop-shadow-lg block transform -rotate-2">Hechos con amor</span>
            <h2 class="font-serif text-4xl md:text-6xl lg:text-7xl font-bold mb-8 uppercase tracking-widest drop-shadow-xl leading-tight">
                El sabor de tus <br>mejores momentos
            </h2>
            <p class="text-lg md:text-xl mb-10 font-light max-w-2xl mx-auto text-gray-200">Pasteles artesanales, postres y gelatinas elaborados diariamente con ingredientes de la más alta calidad.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#destacados" class="bg-rosa-fuerte text-white font-bold text-lg py-4 px-10 rounded-full hover:bg-rosa-hover transition duration-300 shadow-[0_0_20px_rgba(225,0,126,0.5)] transform hover:-translate-y-1">
                    Ver Catálogo
                </a>
                <a href="#nosotros" class="bg-white/20 backdrop-blur-sm border-2 border-white text-white font-bold text-lg py-4 px-10 rounded-full hover:bg-white hover:text-rosa-fuerte transition duration-300">
                    Conócenos
                </a>
            </div>
        </div>
    </header>

    <!-- Sección de Beneficios -->
    <section class="py-12 bg-white border-b border-gray-100">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-gray-200">
                <div class="p-4">
                    <i class="fas fa-truck text-4xl text-rosa-fuerte mb-4"></i>
                    <h4 class="font-serif font-bold text-xl mb-2 text-gray-800">Envío a Domicilio</h4>
                    <p class="text-gray-500 text-sm">Recibe tus pasteles frescos directo en la puerta de tu casa o evento.</p>
                </div>
                <div class="p-4">
                    <i class="fas fa-medal text-4xl text-rosa-fuerte mb-4"></i>
                    <h4 class="font-serif font-bold text-xl mb-2 text-gray-800">Calidad Premium</h4>
                    <p class="text-gray-500 text-sm">Ingredientes 100% naturales, sin conservadores artificiales.</p>
                </div>
                <div class="p-4">
                    <i class="fas fa-calendar-check text-4xl text-rosa-fuerte mb-4"></i>
                    <h4 class="font-serif font-bold text-xl mb-2 text-gray-800">Pedidos Especiales</h4>
                    <p class="text-gray-500 text-sm">Diseñamos el pastel de tus sueños para bodas y XV años.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Productos Destacados (AHORA ES DINÁMICA) -->
    <section id="destacados" class="py-20 bg-fondo-suave">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center mb-16">
                <span class="text-rosa-fuerte font-script text-3xl md:text-4xl">Los favoritos de nuestros clientes</span>
                <h3 class="font-serif text-4xl font-bold mt-2 text-gray-800">PASTELES DESTACADOS</h3>
                <div class="w-24 h-1 bg-rosa-fuerte mx-auto mt-6 rounded"></div>
            </div>

            <!-- Grid de Productos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                @forelse($destacados as $producto)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300 relative group flex flex-col">
                        
                        <!-- Etiquetas visuales al azar para darle el toque de tu diseño anterior -->
                        @if($loop->first)
                            <div class="absolute top-4 left-4 bg-rosa-fuerte text-white text-xs font-bold px-3 py-1 rounded-full z-10 shadow-md">Más Vendido</div>
                        @elseif($loop->last)
                            <div class="absolute top-4 left-4 bg-yellow-400 text-gray-900 text-xs font-bold px-3 py-1 rounded-full z-10 shadow-md"><i class="fas fa-star mr-1"></i>Nuevo</div>
                        @endif

                        <div class="h-64 overflow-hidden bg-gray-50 flex items-center justify-center">
                            @if($producto->foto)
                                <img src="{{ asset('storage/' . $producto->foto) }}" alt="{{ $producto->nombre_p }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <i class="fas fa-birthday-cake text-6xl text-gray-300"></i>
                            @endif
                        </div>
                        
                        <div class="p-6 text-center flex flex-col flex-1 justify-between">
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">{{ $producto->categoria->nombre ?? 'Especiales' }}</p>
                                <h4 class="font-serif text-xl font-bold text-gray-800 mb-2 line-clamp-2">{{ $producto->nombre_p }}</h4>
                            </div>
                            
                            <div class="mt-4">
                                <p class="text-rosa-fuerte font-bold text-2xl mb-4">${{ number_format($producto->precio, 2) }} <span class="text-sm text-gray-400 font-normal">MXN</span></p>

                                <!-- =============================================== -->
                                <!-- LÓGICA DE BOTÓN INTELIGENTE POR ROLES EN INICIO -->
                                <!-- =============================================== -->
                                @if($rolInicio === 'admin' || $rolInicio === 'administrador' || $rolInicio === 'empleado')
                                    <!-- Modo Personal (Bloqueado) -->
                                    <div class="w-full bg-gray-100 text-gray-400 font-bold py-2.5 rounded-full flex items-center justify-center gap-2 text-sm cursor-not-allowed border border-gray-200 shadow-sm">
                                        <i class="fas fa-user-shield"></i> Personal
                                    </div>
                                @elseif($rolInicio === 'cliente')
                                    <!-- Cliente Logueado -->
                                    @if($producto->stock > 0)
                                        <form action="{{ route('cliente.carrito.agregar', $producto->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="cantidad" value="1">
                                            <button type="submit" class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-2 rounded-full hover:bg-rosa-fuerte hover:text-white transition duration-300 flex items-center justify-center gap-2 shadow-sm">
                                                <i class="fas fa-cart-plus"></i> Agregar al carrito
                                            </button>
                                        </form>
                                    @else
                                        <div class="w-full bg-red-50 text-red-400 font-bold py-2.5 rounded-full flex items-center justify-center gap-2 text-sm cursor-not-allowed border border-red-100 shadow-sm">
                                            <i class="fas fa-times"></i> Agotado
                                        </div>
                                    @endif
                                @else
                                    <!-- Visitante (No logueado) -->
                                    <a href="{{ route('login') }}" class="block w-full bg-gray-50 border border-gray-200 text-gray-500 font-bold py-2.5 rounded-full hover:bg-rosa-fuerte hover:text-white hover:border-rosa-fuerte transition duration-300 text-sm shadow-sm">
                                        Inicia sesión para comprar
                                    </a>
                                @endif
                                <!-- =============================================== -->
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16 text-gray-400">
                        <i class="fas fa-store-slash text-6xl mb-4 text-pink-200"></i>
                        <p class="font-bold text-xl">Nuestro catálogo está en preparación.</p>
                        <p>Vuelve muy pronto para ver nuestros deliciosos pasteles.</p>
                    </div>
                @endforelse

            </div>

            <div class="text-center mt-12 anime-btn-bottom opacity-0">
                @php
                    // Redirección inteligente al catálogo correspondiente
                    $rutaCatalogo = route('productos'); // Todos (Admin, Empleado, Visitante) van al catálogo público
                    if ($rolInicio === 'cliente') {
                        $rutaCatalogo = route('cliente.catalogo.index'); // Solo el cliente va a su panel privado
                    }
                @endphp
                <a href="{{ $rutaCatalogo }}" class="inline-flex items-center gap-2 text-rosa-fuerte font-bold hover:text-rosa-hover text-lg group">
                    Ver el catálogo completo <i class="fas fa-arrow-right mt-1 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Sección Nosotros (About) -->
    <section id="nosotros" class="py-20 bg-white">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="flex flex-col lg:flex-row items-center gap-16">

                <!-- Imagen con Cuadro y Animación -->
                <div class="lg:w-1/2 relative">
                    <div class="border-4 border-white p-2 shadow-2xl rounded-2xl bg-white transform rotate-2 hover:rotate-0 transition duration-500 relative z-10">
                        <img src="https://images.unsplash.com/photo-1535254973040-607b474cb50d?q=80&w=1170&auto=format&fit=crop" alt="Pastel de Boda Especial" class="w-full h-[400px] lg:h-[500px] object-cover rounded-xl">
                    </div>

                    <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-2xl shadow-xl hidden md:block z-20">
                        <p class="font-script text-4xl text-rosa-fuerte">20 Años</p>
                        <p class="font-bold text-gray-800 uppercase tracking-widest text-sm">De Tradición</p>
                    </div>
                </div>

                <!-- Texto -->
                <div class="lg:w-1/2 text-center lg:text-left">
                    <span class="text-rosa-fuerte font-script text-3xl">Nuestra Historia</span>
                    <h2 class="font-serif text-4xl lg:text-5xl font-bold text-gray-800 mb-6 mt-2">Horneando sonrisas desde el primer día</h2>
                    <p class="text-gray-600 mb-6 text-lg leading-relaxed">
                        Pasteles Tulipanes, creemos que cada celebración merece un toque dulce y especial. Comenzamos como un pequeño negocio familiar con una receta secreta de tres leches y un horno en casa.
                    </p>
                    <p class="text-gray-600 mb-8 text-lg leading-relaxed">
                        Hoy, seguimos conservando esa misma esencia artesanal. Cada pastel es decorado a mano, utilizando mantequilla real, vainilla natural y frutas frescas seleccionadas día a día. Tu familia merece lo mejor.
                    </p>

                    <div class="flex items-center justify-center lg:justify-start gap-4">
                        <img src="https://ui-avatars.com/api/?name=Darina+Gonzalez&background=E1007E&color=fff&rounded=true" alt="Fundadora" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-bold text-gray-800">Darina González</p>
                            <p class="text-sm text-rosa-fuerte">Fundadora y Chef Repostera</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Banner Promocional -->
    <section class="py-16 bg-rosa-fuerte relative overflow-hidden">
        <div class="absolute top-0 right-0 opacity-10 transform translate-x-1/2 -translate-y-1/4">
            <i class="fas fa-cake text-[300px] text-white"></i>
        </div>

        <div class="container mx-auto px-4 relative z-10 text-center text-white">
            <h2 class="font-serif text-3xl md:text-5xl font-bold mb-4">¿Planeas una Boda o XV Años?</h2>
            <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto font-light text-rosa-claro">Agenda una cita de degustación totalmente gratis y permítenos diseñar el pastel monumental de tus sueños.</p>
            <button class="bg-white text-rosa-fuerte font-bold py-4 px-10 rounded-full hover:bg-gray-100 transition duration-300 shadow-lg text-lg">
                Agendar Degustación
            </button>
        </div>
    </section>

    <!-- Botón Flotante de WhatsApp -->
    <a href="#" class="fixed bottom-6 right-6 bg-green-500 text-white rounded-full shadow-2xl hover:bg-green-600 hover:scale-110 transition-all duration-300 z-50 flex items-center justify-center w-14 h-14">
        <i class="fab fa-whatsapp text-3xl"></i>
        <span class="absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-20 animate-ping"></span>
    </a>

@endsection