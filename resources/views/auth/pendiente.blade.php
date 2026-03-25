<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud Pendiente - Tulipanes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-pink-50 flex items-center justify-center min-h-screen p-4">

<div class="bg-white rounded-3xl shadow-xl max-w-md w-full p-8 text-center border-t-8 border-pink-500">
    <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-user-clock text-4xl text-pink-500"></i>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-4">¡Solicitud en Revisión!</h2>

    <p class="text-gray-600 mb-6 leading-relaxed">
        Hemos recibido tu registro como <strong>Empleado</strong> de Pastelería Tulipanes.
        Por razones de seguridad, un Administrador debe verificar tu identidad y aprobar tu cuenta para darte acceso al sistema.
    </p>

    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl text-sm mb-8 text-left flex gap-3">
        <i class="fas fa-info-circle mt-1"></i>
        <p>Por favor, avísale a tu gerente que ya te registraste para que te dé acceso rápido.</p>
    </div>

    <!-- Botón para regresar a la página principal de la tienda -->
    <a href="/" class="block w-full bg-pink-500 text-white font-bold py-3 px-4 rounded-xl hover:bg-pink-600 transition-colors shadow-md">
        Regresar a la Tienda
    </a>
</div>

</body>
</html>
