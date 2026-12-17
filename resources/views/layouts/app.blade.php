<!-- ==========================================

ARCHIVO 1: resources/views/layouts/app.blade.php

========================================== -->

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'NEX | Technology')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

    <header class="navbar">

<a href="/" class="logo">
    <img src="{{ asset('logo/nex-logo.svg') }}" alt="NEX">
</a>
        <nav class="nav-links">

            <a href="/">Inicio</a>

            <a href="/catalogo">Catálogo</a>

            <a href="/catalogo/celulares">Celulares</a>

            <a href="/catalogo/tablets">Tablets</a>

            <a href="/catalogo/lentes">Smart Glasses</a>

            <a href="/nosotros">Nosotros</a>

            <a href="/contacto">Contacto</a>

        </nav>

        <a href="/carrito" class="cart">🛒</a>

    </header>

    @yield('content')

</body>

</html>