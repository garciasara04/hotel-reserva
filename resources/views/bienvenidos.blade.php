<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hotel Paraíso</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   
    @vite('resources/css/app.css')
</head>

<body class="h-screen flex flex-col font-sans overflow-hidden">

    
    <div class="relative h-[60%] bg-cover bg-center"
    style="background-image: url('{{ asset('images/fondo.png') }}')">

        <div class="absolute inset-0 bg-green-900/60 flex items-center justify-center">

          
            <div class="bg-white/90 p-10 rounded-2xl text-center shadow-2xl max-w-md w-full">

                <h1 class="text-4xl font-extrabold text-green-700 mb-6">
                    Hotel Paraíso
                </h1>

                <div class="flex justify-center gap-4">
                    <a href="{{ route('register') }}"
                       class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 px-6 rounded-lg text-lg transition">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 px-6 rounded-lg text-lg transition">
                        Login
                    </a>
                </div>

            </div>
        </div>
    </div>

  
    <div class="h-[40%] bg-gray-100 flex items-center justify-center px-6">

        <div class="text-center max-w-2xl">
            <h2 class="text-2xl font-bold text-green-700 mb-4">
                ¿Qué ofrecemos?
            </h2>

            <p class="text-gray-600 leading-relaxed">
                En Hotel Paraíso te ofrecemos una experiencia única de descanso y confort.
                Nuestro sistema de reservas te permite encontrar habitaciones disponibles
                de forma rápida y sencilla. Disfruta de instalaciones modernas, atención
                personalizada y un ambiente natural perfecto para relajarte.
            </p>
        </div>

    </div>

</body>
</html>