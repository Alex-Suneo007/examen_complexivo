<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Subastas Agrícolas')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <nav class="bg-green-700 p-4 text-white">
        <div class="container mx-auto flex justify-between">
            <a href="/" class="font-bold">Subastas Agrícolas</a>

            @auth
                <div class="flex gap-6">
                    <a href="/subastas" class="hover:underline">Subastas</a>
                    <a href="/lotes/create" class="hover:underline">Publicar Lote</a>
                    <a href="/logout" class="hover:underline">Salir</a>
                </div>
            @else
                <div class="flex gap-6">
                    <a href="/login" class="hover:underline">Login</a>
                    <a href="/register" class="hover:underline">Registro</a>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container mx-auto py-6">
        @yield('content')
    </main>
</body>
</html>
