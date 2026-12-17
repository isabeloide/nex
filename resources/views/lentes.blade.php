{{-- =====================================================

ARCHIVO: resources/views/lentes.blade.php

PEGAR TODO EL CÓDIGO

===================================================== --}}

@extends('layouts.app')

@section('title', 'NEX Vision | NEX')

@section('content')

@php

    $colors = [

        'blue' => [

            'name' => 'Azul oscuro',

            'image' => 'images/glasses/nex-vision-blue.png',

            'hex' => '#253B59'

        ],

        'silver' => [

            'name' => 'Plateado',

            'image' => 'images/glasses/nex-vision-silver.png',

            'hex' => '#C8C8C8'

        ],

        'black' => [

            'name' => 'Negro',

            'image' => 'images/glasses/nex-vision-black.png',

            'hex' => '#202020'

        ],

    ];

    $selectedColor = request('color', 'black');

    if (!isset($colors[$selectedColor])) {

        $selectedColor = 'black';

    }

@endphp

<main class="phone-page glasses-page">

    {{-- HERO --}}

    <section class="phone-hero">

        <div class="phone-visual">

            <div class="phone-glow"></div>

            <img

                src="{{ asset($colors[$selectedColor]['image']) }}"

                alt="NEX Vision {{ $colors[$selectedColor]['name'] }}"

            >

        </div>

        <div class="phone-info">

            <span class="phone-eyebrow">INTRODUCING NEX VISION</span>

            <h1>NEX Vision.</h1>

            <h2>See beyond what you imagine.</h2>

            <p class="phone-description">

                Una nueva forma de experimentar el mundo.

                NEX Vision combina un diseño moderno con tecnología

                inteligente para llevar la conectividad y la innovación

                directamente a tu mirada.

            </p>

            {{-- CARACTERÍSTICAS PRINCIPALES --}}

            <div class="phone-highlights">

                <div class="phone-highlight">

                    <span>◎</span>

                    <strong>Smart Display</strong>

                    <small>Información visual</small>

                </div>

                <div class="phone-highlight">

                    <span>◉</span>

                    <strong>HD Camera</strong>

                    <small>Captura inteligente</small>

                </div>

                <div class="phone-highlight">

                    <span>♫</span>

                    <strong>Audio integrado</strong>

                    <small>Sonido envolvente</small>

                </div>

                <div class="phone-highlight">

                    <span>ϟ</span>

                    <strong>Smart Connect</strong>

                    <small>Conectividad inteligente</small>

                </div>

            </div>

            {{-- SELECTOR DE COLORES --}}

            <div class="phone-color-section">

                <span>Elegí tu color:</span>

                <div class="phone-colors">

                    @foreach ($colors as $key => $color)

                        <a

                            href="{{ url('/catalogo/lentes') }}?color={{ $key }}"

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

    <input type="hidden" name="product" value="nex-vision">
    <input type="hidden" name="color" value="{{ $selectedColor }}">

    <button type="submit" class="cart-add-button">
        Agregar al carrito +
    </button>
</form>
                <a

                    href="https://wa.me/595992928305?text={{ urlencode('¡Hola! Quisiera consultar la disponibilidad de los NEX Vision en color ' . $colors[$selectedColor]['name'] . '.') }}"

                    class="phone-buy-button"

                    target="_blank"

                    rel="noopener noreferrer"

                >

                    Consultar disponibilidad ↗

                </a>

                <a href="#glasses-specs" class="phone-spec-button">

                    Ver especificaciones ↓

                </a>

            </div>

        </div>

    </section>

    {{-- ATRIBUTOS --}}

    <section class="phone-features">

        <div class="phone-section-title">

            <span>THE FUTURE IS IN YOUR VIEW</span>

            <h2>La tecnología toma una nueva perspectiva.</h2>

            <p>Innovación diseñada para acompañarte en cada momento.</p>

        </div>

        <div class="phone-feature-grid">

            <article class="phone-feature-card">

                <span>01 — DISPLAY</span>

                <h3>Información a tu alcance.</h3>

                <p>

                    Una experiencia visual inteligente que integra

                    información digital en tu entorno.

                </p>

            </article>

            <article class="phone-feature-card">

                <span>02 — CAMERA</span>

                <h3>Momentos que permanecen.</h3>

                <p>

                    Capturá fotografías y videos desde una perspectiva

                    diferente.

                </p>

            </article>

            <article class="phone-feature-card">

                <span>03 — AUDIO</span>

                <h3>Sonido integrado.</h3>

                <p>

                    Disfrutá de una experiencia de audio práctica

                    mientras seguís conectado con tu entorno.

                </p>

            </article>

            <article class="phone-feature-card">

                <span>04 — CONNECTIVITY</span>

                <h3>Siempre conectado.</h3>

                <p>

                    Conectividad inteligente para acceder a las

                    funciones de tu dispositivo.

                </p>

            </article>

        </div>

    </section>

    {{-- ESPECIFICACIONES --}}

    <section class="phone-specifications" id="glasses-specs">

        <div class="phone-section-title">

            <span>TECHNICAL DETAILS</span>

            <h2>Conocé cada detalle.</h2>

        </div>

        <div class="spec-list">

            <div class="spec-row">

                <span>Tipo de dispositivo</span>

                <strong>Smart Glasses</strong>

            </div>

            <div class="spec-row">

                <span>Pantalla</span>

                <strong>Smart Display</strong>

            </div>

            <div class="spec-row">

                <span>Cámara</span>

                <strong>HD Camera</strong>

            </div>

            <div class="spec-row">

                <span>Audio</span>

                <strong>Sistema integrado</strong>

            </div>

            <div class="spec-row">

                <span>Conectividad</span>

                <strong>Bluetooth / Smart Connect</strong>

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

        <h2>See beyond.<br>Think beyond.</h2>

        <p>El futuro de la tecnología está frente a tus ojos.</p>

        <a href="/catalogo">Explorar NEX →</a>

    </section>

</main>

@endsection

