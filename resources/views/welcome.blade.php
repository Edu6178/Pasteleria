@extends('layouts.app')

@section('title', 'Inicio - Pastelería Tulipanes')

@section('content')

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

    <!-- Sección Productos Destacados -->
    <section id="destacados" class="py-20 bg-fondo-suave">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center mb-16">
                <span class="text-rosa-fuerte font-script text-3xl md:text-4xl">Los favoritos de nuestros clientes</span>
                <h3 class="font-serif text-4xl font-bold mt-2 text-gray-800">PASTELES DESTACADOS</h3>
                <div class="w-24 h-1 bg-rosa-fuerte mx-auto mt-6 rounded"></div>
            </div>

            <!-- Grid de Productos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300 relative group">
                    <div class="absolute top-4 left-4 bg-rosa-fuerte text-white text-xs font-bold px-3 py-1 rounded-full z-10">Más Vendido</div>
                    <div class="h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=1089&auto=format&fit=crop" alt="Pastel de Fresa" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tradicional</p>
                        <h4 class="font-serif text-xl font-bold text-gray-800 mb-2">Pastel Tres Leches de Fresa</h4>
                        <p class="text-rosa-fuerte font-bold text-2xl mb-4">$450.00 <span class="text-sm text-gray-400 font-normal">MXN</span></p>
                        <button class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-2 rounded-full hover:bg-rosa-fuerte hover:text-white transition duration-300">
                            Agregar al carrito
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300 relative group">
                    <div class="h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?q=80&w=2003&auto=format&fit=crop" alt="Pastel Chocolate" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Gourmet</p>
                        <h4 class="font-serif text-xl font-bold text-gray-800 mb-2">Trufa de Chocolate Intenso</h4>
                        <p class="text-rosa-fuerte font-bold text-2xl mb-4">$520.00 <span class="text-sm text-gray-400 font-normal">MXN</span></p>
                        <button class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-2 rounded-full hover:bg-rosa-fuerte hover:text-white transition duration-300">
                            Agregar al carrito
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300 relative group">
                    <div class="h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?q=80&w=987&auto=format&fit=crop" alt="Cupcakes" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Postres</p>
                        <h4 class="font-serif text-xl font-bold text-gray-800 mb-2">Caja de 6 Cupcakes Surtidos</h4>
                        <p class="text-rosa-fuerte font-bold text-2xl mb-4">$210.00 <span class="text-sm text-gray-400 font-normal">MXN</span></p>
                        <button class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-2 rounded-full hover:bg-rosa-fuerte hover:text-white transition duration-300">
                            Agregar al carrito
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300 relative group">
                    <div class="absolute top-4 left-4 bg-yellow-400 text-gray-900 text-xs font-bold px-3 py-1 rounded-full z-10"><i class="fas fa-star mr-1"></i>Nuevo</div>
                    <div class="h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1535254973040-607b474cb50d?q=80&w=1170&auto=format&fit=crop" alt="Pastel Zarzamora" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Especiales</p>
                        <h4 class="font-serif text-xl font-bold text-gray-800 mb-2">Cheesecake de Zarzamora</h4>
                        <p class="text-rosa-fuerte font-bold text-2xl mb-4">$480.00 <span class="text-sm text-gray-400 font-normal">MXN</span></p>
                        <button class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-2 rounded-full hover:bg-rosa-fuerte hover:text-white transition duration-300">
                            Agregar al carrito
                        </button>
                    </div>
                </div>

            </div>

            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center gap-2 text-rosa-fuerte font-bold hover:text-rosa-hover text-lg">
                    Ver todos los pasteles <i class="fas fa-arrow-right mt-1"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Sección Nosotros (About) CON EL CUADRO INCLINADO -->
    <section id="nosotros" class="py-20 bg-white">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="flex flex-col lg:flex-row items-center gap-16">

                <!-- Imagen con Cuadro y Animación -->
                <div class="lg:w-1/2 relative">
                    <!-- Efecto de cuadro inclinado que se endereza al pasar el mouse -->
                    <div class="border-4 border-white p-2 shadow-2xl rounded-2xl bg-white transform rotate-2 hover:rotate-0 transition duration-500 relative z-10">
                        <img src="https://images.unsplash.com/photo-1535254973040-607b474cb50d?q=80&w=1170&auto=format&fit=crop" alt="Pastel de Boda Especial" class="w-full h-[400px] lg:h-[500px] object-cover rounded-xl">
                    </div>

                    <!-- Etiqueta de 20 Años -->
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
                        Pasteles Tulipanes, creemos que cada celebración merece  un toque dulce y especial. Comenzamos como un pequeño negocio familiar con una receta secreta de tres leches y un horno en casa.
                    </p>
                    <p class="text-gray-600 mb-8 text-lg leading-relaxed">
                        Hoy, seguimos conservando esa misma esencia artesanal. Cada pastel es decorado a mano, utilizando mantequilla real, vainilla natural y frutas frescas seleccionadas día a día. Tu familia merece lo mejor.
                    </p>

                    <div class="flex items-center justify-center lg:justify-start gap-4">
                        <img src="https://ui-avatars.com/api/?name=Maria+Gonzalez&background=E1007E&color=fff&rounded=true" alt="Fundadora" class="w-12 h-12">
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
