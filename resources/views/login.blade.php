<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Hotel Paraíso</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')
</head>

<body class="h-screen font-sans">

    <!-- FONDO -->
    <div class="relative h-full bg-cover bg-center"
         style="background-image: url('{{ asset('images/fondo.png') }}')">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-green-900/70 flex items-center justify-center">

            <!-- FORMULARIO -->
            <div class="bg-white/95 p-10 rounded-2xl shadow-2xl w-full max-w-md">

                <h2 class="text-3xl font-bold text-green-700 text-center mb-6">
                    Iniciar Sesión
                </h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    {{-- MENSAJE DE ÉXITO --}}
                    @if (session('success'))
                        <x-alert type="success">
                            {{ session('success') }}
                        </x-alert>
                    @endif

                    {{-- ERRORES --}}
                    @if ($errors->any())
                        <x-alert type="error">
                            {{ $errors->first() }}
                        </x-alert>
                    @endif
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-1">
                            Correo electrónico
                        </label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-1">
                            Contraseña
                        </label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

  
                    <!-- Botón -->
                    <button type="submit"
                            class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 rounded-lg transition">
                        Ingresar
                    </button>

                </form>

                <!-- Link register -->
                <p class="text-center text-sm text-gray-600 mt-4">
                    ¿No tienes cuenta?
                    <a href="{{ route('register') }}" class="text-green-700 font-semibold hover:underline">
                        Regístrate
                    </a>
                </p>
                <p class="text-center text-sm text-gray-600 mt-4">
                    ¿Deseas volver al inicio?
                    <a href="/" class="text-green-700 font-semibold hover:underline">
                        Inicio
                    </a>
                </p>

            </div>

        </div>
    </div>

</body>
</html>