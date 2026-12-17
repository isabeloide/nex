{{-- =====================================================

ARCHIVO: resources/views/tablets.blade.php

PEGAR TODO EL CÓDIGO

===================================================== --}}

@extends('layouts.app')

@section('title', 'NEX Tab Pro | NEX')

@section('content')

@php

    $colors = [

        'blue' => [

            'name' => 'Azul oscuro',

            'image' => 'images/tablets/nex-tab-pro-blue.png',

            'hex' => '#253B59'

        ],

        'silver' => [

            'name' => 'Plateado',

            'image' => 'images/tablets/nex-tab-pro-silver.png',

            'hex' => '#C8C8C8'

        ],

        'black' => [

            'name' => 'Negro',

            'image' => 'images/tablets/nex-tab-pro-black.png',

            'hex' => '#202020'

        ],

    ];

    $selectedColor = request('color', 'silver');

    if (!isset($colors[$selectedColor])) {

        $selectedColor = 'silver';

    }

@endphp

<main class="phone-page tablet-page">

    {{-- HERO --}}

    <section class="phone-hero">

        <div class="phone-visual">

            <div class="phone-glow"></div>

            <img

                src="{{ asset($colors[$selectedColor]['image']) }}"

                alt="NEX Tab Pro {{ $colors[$selectedColor]['name'] }}"

            >

        </div>

        <div class="phone-info">

            <span class="phone-eyebrow">INTRODUCING NEX TAB PRO</span>

            <h1>NEX Tab Pro.</h1>

            <h2>Creatividad y productividad sin límites.</h2>

            <p class="phone-description">

                La NEX Tab Pro combina un diseño sofisticado con tecnología

                inteligente. Una tablet diseñada para acompañarte en tus

                proyectos, entretenimiento y momentos de creatividad.

            </p>

            {{-- CARACTERÍSTICAS --}}

            <div class="phone-highlights">

                <div class="phone-highlight">

                    <span>▯</span>

                    <strong>12.9” OLED</strong>

                    <small>Pantalla inmersiva</small>

                </div>

                <div class="phone-highlight">

                    <span>◎</span>

                    <strong>50 MP</strong>

                    <small>Cámara avanzada</small>

                </div>

                <div class="phone-highlight">

                    <span>▦</span>

                    <strong>NEX Core</strong>

                    <small>Alto rendimiento</small>

                </div>

                <div class="phone-highlight">

                    <span>ϟ</span>

                    <strong>10.000 mAh</strong>

                    <small>Batería de larga duración</small>

                </div>

            </div>

            {{-- SELECTOR DE COLORES --}}

            <div class="phone-color-section">

                <span>Elegí tu color:</span>

                <div class="phone-colors">

                    @foreach ($colors as $key => $color)

                        <a

                            href="{{ url('/catalogo/tablets') }}?color={{ $key }}"

                            class="phone-color {{ $selectedColor === $key ? 'active' : '' }}"

                            style="--swatch: {{ $color['hex'] }}"

                            title="{{ $color['name'] }}"

                            aria-label="{{ $color['name'] }}"

                        ></a>

                    @endforeach

                </div>

                <p>{{ $colors[$selectedColor]['name'] }}</p>

            </div>

            {{-- BOTONES --}}

            <div class="phone-actions">

            <form action="{{ route('carrito.add') }}" method="POST">
    @csrf

    <input type="hidden" name="product" value="nex-tab-pro">
    <input type="hidden" name="color" value="{{ $selectedColor }}">

    <button type="submit" class="cart-add-button">
        Agregar al carrito +
    </button>
</form>
                <a

                    href="https://wa.me/595992928305?text={{ urlencode('¡Hola! Quisiera consultar la disponibilidad de la NEX Tab Pro en color ' . $colors[$selectedColor]['name'] . '.') }}"

                    class="phone-buy-button"

                    target="_blank"

                    rel="noopener noreferrer"

                >

                    Consultar disponibilidad ↗

                </a>

                <a href="#tablet-specs" class="phone-spec-button">

                    Ver especificaciones ↓

                </a>

            </div>

        </div>

    </section>

    {{-- ATRIBUTOS --}}

    <section class="phone-features">

        <div class="phone-section-title">

            <span>DESIGNED TO CREATE</span>

            <h2>Tu creatividad, sin límites.</h2>

            <p>Una experiencia tecnológica diseñada para ir más allá.</p>

        </div>

        <div class="phone-feature-grid">

            <article class="phone-feature-card">

                <span>01 — DISPLAY</span>

                <h3>Una pantalla extraordinaria.</h3>

                <p>

                    Disfrutá de imágenes nítidas, colores vibrantes

                    y una experiencia visual envolvente.

                </p>

            </article>

            <article class="phone-feature-card">

                <span>02 — CAMERA</span>

                <h3>Capturá tus ideas.</h3>

                <p>

                    Una cámara avanzada para videollamadas,

                    fotografías y creación de contenido.

                </p>

            </article>

            <article class="phone-feature-card">

                <span>03 — PERFORMANCE</span>

                <h3>Productividad inteligente.</h3>

                <p>

                    Rendimiento pensado para trabajar,

                    estudiar y disfrutar de tus aplicaciones.

                </p>

            </article>

            <article class="phone-feature-card">

                <span>04 — BATTERY</span>

                <h3>Seguí creando.</h3>

                <p>

                    Una batería diseñada para acompañarte

                    durante largas jornadas de uso.

                </p>

            </article>

        </div>

    </section>

    {{-- ESPECIFICACIONES --}}

    <section class="phone-specifications" id="tablet-specs">

        <div class="phone-section-title">

            <span>TECHNICAL DETAILS</span>

            <h2>Conocé cada detalle.</h2>

        </div>

        <div class="spec-list">

            <div class="spec-row">

                <span>Pantalla</span>

                <strong>12.9 pulgadas OLED</strong>

            </div>

            <div class="spec-row">

                <span>Cámara principal</span>

                <strong>50 MP</strong>

            </div>

            <div class="spec-row">

                <span>Procesador</span>

                <strong>NEX Core</strong>

            </div>

            <div class="spec-row">

                <span>Batería</span>

                <strong>10.000 mAh</strong>

            </div>

            <div class="spec-row">

                <span>Conectividad</span>

                <strong>Wi-Fi / Bluetooth</strong>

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

        <p>Descubrí una nueva forma de crear y experimentar.</p>

        <a href="/catalogo">Explorar NEX →</a>

    </section>

</main>

@endsection