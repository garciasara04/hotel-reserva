<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hotel Paraíso</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 font-sans">

    <!-- 🔹 NAVBAR -->
    <nav class="bg-green-700 text-white px-8 py-4 flex justify-between items-center">

        <!-- Izquierda -->
        <div class="flex gap-6 font-semibold">
            <a href="#" class="hover:text-yellow-300">Inicio</a>
            <a href="#" class="hover:text-yellow-300">Habitaciones</a>
            <a href="#" class="hover:text-yellow-300">Reservar</a>
        </div>

        <!-- Derecha -->
        <div class="flex items-center gap-4">
            <span class="font-bold">
                👤 {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-500 hover:bg-red-600 px-4 py-1 rounded">
                    Salir
                </button>
            </form>
        </div>

    </nav>

    <!-- 🔹 HERO (IMAGEN PRINCIPAL) -->
    <div class="relative h-[50vh] bg-cover bg-center"
         style="background-image: url('{{ asset('images/fondo.png') }}')">

        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">

            <div class="bg-gray-800/70 text-white p-10 rounded-xl text-center max-w-xl">
                <h1 class="text-4xl font-bold mb-4">
                    Bienvenido a Hotel Paraíso
                </h1>
                <p>
                    Disfruta de la mejor experiencia en confort, lujo y tranquilidad.
                </p>
            </div>

        </div>
    </div>

    <!-- 🔹 HABITACIONES -->
    <div class="py-16 px-8 text-center">

        <h2 class="text-3xl font-bold text-green-700 mb-10">
            Nuestras Habitaciones
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- Individual -->
            <a href="/habitacion/individual" class="block bg-white rounded-xl shadow hover:scale-105 transition">
                <img src="{{ asset('images/habitacion1.jpg') }}" class="rounded-t-xl h-48 w-full object-cover">
                <div class="p-4 font-bold">Habitación Individual</div>
            </a>

            <!-- Doble -->
            <a href="/habitacion/doble" class="block bg-white rounded-xl shadow hover:scale-105 transition">
                <img src="{{ asset('images/habitacion2.jpg') }}" class="rounded-t-xl h-48 w-full object-cover">
                <div class="p-4 font-bold">Habitación Doble</div>
            </a>

            <!-- Suite -->
            <a href="/habitacion/suite" class="block bg-white rounded-xl shadow hover:scale-105 transition">
                <img src="{{ asset('images/habitacion3.jpg') }}" class="rounded-t-xl h-48 w-full object-cover">
                <div class="p-4 font-bold">Suite</div>
            </a>

        </div>

    </div>

    <!-- 🔹 CARRUSEL SIMPLE -->
    <div class="py-16 bg-white text-center">

        <h2 class="text-3xl font-bold text-green-700 mb-8">
            Nuestro Hotel
        </h2>

        <div class="flex overflow-x-auto gap-6 px-6">

            <img src="{{ asset('images/hotel1.jpg') }}" class="h-60 rounded-lg">
            <img src="{{ asset('images/hotel2.jpg') }}" class="h-60 rounded-lg">
            <img src="{{ asset('images/hotel3.jpg') }}" class="h-60 rounded-lg">

        </div>

        <a href="/reservar"
           class="inline-block mt-8 bg-yellow-400 hover:bg-yellow-500 px-8 py-3 rounded-lg font-bold">
            Reservar ahora
        </a>

    </div>

</body>
</html>