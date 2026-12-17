{{-- =====================================================

ARCHIVO: resources/views/celulares.blade.php

PEGAR TODO ESTE CÓDIGO

===================================================== --}}

@extends('layouts.app')

@section('title', 'NEX One Pro | NEX')

@section('content')

@php

    $colors = [

        'blue' => [

            'name' => 'Azul oscuro',

            'image' => 'images/celulares/nex-one-pro-blue.png',

            'hex' => '#253B59'

        ],

        'silver' => [

            'name' => 'Plateado',

            'image' => 'images/celulares/nex-one-pro-silver.png',

            'hex' => '#C8C8C8'

        ],

        'black' => [

            'name' => 'Negro',

            'image' => 'images/celulares/nex-one-pro-black.png',

            'hex' => '#202020'

        ],

    ];

    $selectedColor = request('color', 'blue');

    if (!isset($colors[$selectedColor])) {

        $selectedColor = 'blue';

    }

@endphp

<main class="phone-page">

    {{-- HERO DEL PRODUCTO --}}

    <section class="phone-hero">

        <div class="phone-visual">

            <div class="phone-glow"></div>

            <img

                src="{{ asset($colors[$selectedColor]['image']) }}"

                alt="NEX One Pro {{ $colors[$selectedColor]['name'] }}"

            >

        </div>

        <div class="phone-info">

            <span class="phone-eyebrow">INTRODUCING NEX ONE PRO</span>

            <h1>NEX One Pro.</h1>

            <h2>Potencia, diseño y conectividad sin límites.</h2>

            <p class="phone-description">

                El NEX One Pro combina un diseño elegante con tecnología

                de última generación. Diseñado para ofrecer una experiencia

                extraordinaria en cada momento de tu día.

            </p>

            {{-- CARACTERÍSTICAS PRINCIPALES --}}

            <div class="phone-highlights">

                <div class="phone-highlight">

                    <span>◯</span>

                    <strong>6.7” OLED</strong>

                    <small>Pantalla inmersiva</small>

                </div>

                <div class="phone-highlight">

                    <span>◎</span>

                    <strong>Triple 50 MP</strong>

                    <small>Cámara profesional</small>

                </div>

                <div class="phone-highlight">

                    <span>▦</span>

                    <strong>NEX Core</strong>

                    <small>Alto rendimiento</small>

                </div>

                <div class="phone-highlight">

                    <span>ϟ</span>

                    <strong>5.000 mAh</strong>

                    <small>Batería de larga duración</small>

                </div>

            </div>

            {{-- SELECTOR DE COLORES --}}

            <div class="phone-color-section">

                <span>Elegí tu color:</span>

                <div class="phone-colors">

                    @foreach ($colors as $key => $color)

                        <a

                            href="{{ request()->fullUrlWithQuery(['color' => $key]) }}"

                            class="phone-color {{ $selectedColor === $key ? 'active' : '' }}"

                            style="--swatch: {{ $color['hex'] }}"

                            title="{{ $color['name'] }}"

                            aria-label="{{ $color['name'] }}"

                        ></a>

                    @endforeach

                </div>

                <p>{{ $colors[$selectedColor]['name'] }}</p>

            </div>

<div class="phone-actions">
<form action="{{ route('carrito.add') }}" method="POST">
    @csrf

    <input type="hidden" name="product" value="nex-one-pro">
    <input type="hidden" name="color" value="{{ $selectedColor }}">

    <button type="submit" class="cart-add-button">
        Agregar al carrito +
    </button>
</form>
    <a
        href="https://wa.me/595992928305?text=Hola%21%20Quisiera%20consultar%20la%20disponibilidad%20del%20NEX%20One%20Pro."
        class="phone-buy-button"
        target="_blank"
        rel="noopener noreferrer"
    >
        Consultar disponibilidad ↗
    </a>

    <a href="#phone-specs" class="phone-spec-button">
        Ver especificaciones ↓
    </a>

</div>

        </div>

    </section>

    {{-- SECCIÓN DE ATRIBUTOS --}}

    <section class="phone-features">

        <div class="phone-section-title">

            <span>DESIGNED TO IMPRESS</span>

            <h2>Mucho más que un smartphone.</h2>

            <p>Todo lo que necesitás. En un solo dispositivo.</p>

        </div>

        <div class="phone-feature-grid">

            <article class="phone-feature-card feature-screen">

                <span>01 — DISPLAY</span>

                <h3>Una pantalla extraordinaria.</h3>

                <p>

                    Una experiencia visual envolvente con colores intensos,

                    gran nitidez y movimientos fluidos.

                </p>

            </article>

            <article class="phone-feature-card feature-camera">

                <span>02 — CAMERA</span>

                <h3>Capturá cada detalle.</h3>

                <p>

                    Un sistema de cámaras diseñado para capturar tus

                    momentos con gran nivel de detalle.

                </p>

            </article>

            <article class="phone-feature-card feature-performance">

                <span>03 — PERFORMANCE</span>

                <h3>Potencia para todo.</h3>

                <p>

                    Rendimiento pensado para acompañarte en tus tareas,

                    entretenimiento y creatividad.

                </p>

            </article>

            <article class="phone-feature-card feature-battery">

                <span>04 — BATTERY</span>

                <h3>Energía durante todo el día.</h3>

                <p>

                    Una batería diseñada para que puedas disfrutar

                    de tu dispositivo durante más tiempo.

                </p>

            </article>

        </div>

    </section>

    {{-- ESPECIFICACIONES --}}

    <section class="phone-specifications" id="phone-specs">

        <div class="phone-section-title">

            <span>TECHNICAL DETAILS</span>

            <h2>Conocé cada detalle.</h2>

        </div>

        <div class="spec-list">

            <div class="spec-row">

                <span>Pantalla</span>

                <strong>6.7 pulgadas OLED</strong>

            </div>

            <div class="spec-row">

                <span>Cámara principal</span>

                <strong>Sistema triple de 50 MP</strong>

            </div>

            <div class="spec-row">

                <span>Procesador</span>

                <strong>NEX Core</strong>

            </div>

            <div class="spec-row">

                <span>Batería</span>

                <strong>5.000 mAh</strong>

            </div>

            <div class="spec-row">

                <span>Conectividad</span>

                <strong>5G / Wi-Fi</strong>

            </div>

            <div class="spec-row">

                <span>Colores disponibles</span>

                <strong>Azul oscuro, plateado y negro</strong>

            </div>

        </div>

    </section>

    {{-- CIERRE --}}

    <section class="phone-final">

        <span>THE NEXT GENERATION</span>

        <h2>Technology.<br>Reimagined.</h2>

        <p>Descubrí una nueva forma de experimentar la tecnología.</p>

        <a href="/catalogo">Explorar NEX →</a>

    </section>

</main>

@endsection