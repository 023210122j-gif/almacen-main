<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registro de Productos</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <div>
        @auth
            <div class="container mx-auto max-w-7xl mt-4 px-6 py-3 bg-white rounded-xl shadow flex justify-between items-center">
                <span class="font-semibold text-gray-700">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-1.5 rounded hover:bg-red-700 text-sm">
                        Salir
                    </button>
                </form>
            </div>
        @endauth

        <div class="container mx-auto py-10 px-6 rounded-2xl bg-gradient-to-b from-gray-300 to-gray-500 shadow-lg max-w-7xl mt-4">
            <div class="col-span-1">
                @yield('menu')
            </div>
            <div class="col-span-3">
                @yield('contenido')
            </div>
            <div class="col-span-2">
                @yield('formulario')
            </div>
        </div>
    </div>
</body>
</html>
