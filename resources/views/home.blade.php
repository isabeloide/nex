<!-- ==========================================

ARCHIVO: resources/views/home.blade.php

========================================== -->

@extends('layouts.app')

@section('title', 'NEX | Technology')

@section('content')

<main>

    <!-- HERO PRINCIPAL -->

    <section class="hero">

        <div class="hero-content">

            <span class="hero-label">THE FUTURE IS HERE</span>

            <h1>

                Technology.<br>

                <span>Reimagined.</span>

            </h1>

            <p>

                Descubrí una nueva forma de experimentar la tecnología.

                Innovación, diseño y rendimiento en un solo lugar.

            </p>

            <div class="hero-buttons">

                <a href="/catalogo" class="btn-primary">Explorar productos</a>

                <a href="/nosotros" class="btn-secondary">Conocé NEX →</a>

            </div>

        </div>

        <div class="hero-image">

            <img src="{{ asset('images/hero-tech.png') }}" alt="Smartphone NEX">

        </div>

    </section>

    <!-- CATEGORÍAS -->

    <section class="categories">

        <div class="section-heading">

            <span>EXPLORE NEX</span>

            <h2>Find your next<br>favorite device.</h2>

            <p>Tecnología diseñada para acompañarte todos los días.</p>

        </div>

        <div class="category-grid">

            <a href="/catalogo/celulares" class="category-card">

                <div class="category-image">

                    <img src="{{ asset('images/celulares.png') }}" alt="Smartphones">

                </div>

                <div class="category-info">

                    <span>01 / MOBILE</span>

                    <h3>Smartphones</h3>

                    <p>Potencia y diseño en tus manos.</p>

                    <span class="category-link">Explorar →</span>

                </div>

            </a>

            <a href="/catalogo/tablets" class="category-card">

                <div class="category-image">

                    <img src="{{ asset('images/tablets.png') }}" alt="Tablets">

                </div>

                <div class="category-info">

                    <span>02 / PRODUCTIVITY</span>

                    <h3>Tablets</h3>

                    <p>Ideas sin límites.</p>

                    <span class="category-link">Explorar →</span>

                </div>

            </a>

            <a href="/catalogo/lentes" class="category-card">

                <div class="category-image">

                    <img src="{{ asset('images/lentes.png') }}" alt="Smart Glasses">

                </div>

                <div class="category-info">

                    <span>03 / WEARABLES</span>

                    <h3>Smart Glasses</h3>

                    <p>El futuro, frente a tus ojos.</p>

                    <span class="category-link">Explorar →</span>

                </div>

            </a>

        </div>

    </section>

    <!-- PRODUCTO DESTACADO -->

    <section class="featured-product">

        <div class="featured-content">

            <span class="featured-label">INTRODUCING NEX</span>

            <h2>Meet your<br>next device.</h2>

            <p>

                Descubrí dispositivos que combinan innovación,

                diseño y tecnología para transformar tu día a día.

            </p>

            <a href="/catalogo" class="featured-button">

                Descubrir productos →

            </a>

        </div>

        <div class="featured-visual">

            <img src="{{ asset('images/hero-tech.png') }}" alt="Tecnología NEX">

        </div>

    </section>

    <!-- NOVEDADES -->

    <section class="new-arrivals">

        <div class="arrivals-heading">

            <div>

                <span>THE LATEST</span>

                <h2>New arrivals.</h2>

                <p>Lo último en tecnología, ahora en NEX.</p>

            </div>

            <a href="/catalogo">Ver catálogo completo →</a>

        </div>

        <div class="arrivals-grid">

            <article class="arrival-card">

                <div class="arrival-image">

                    <img src="{{ asset('images/celulares2.png') }}" alt="Smartphone">

                </div>

                <span>SMARTPHONES</span>

                <h3>Discover what's next.</h3>

                <a href="/catalogo/celulares">Descubrir →</a>

            </article>

            <article class="arrival-card">

                <div class="arrival-image">

                    <img src="{{ asset('images/tablets2.png') }}" alt="Tablet">

                </div>

                <span>TABLETS</span>

                <h3>Think beyond limits.</h3>

                <a href="/catalogo/tablets">Descubrir →</a>

            </article>

            <article class="arrival-card">

                <div class="arrival-image">

                    <img src="{{ asset('images/lentes2.png') }}" alt="Smart Glasses">

                </div>

                <span>SMART GLASSES</span>

                <h3>See a new perspective.</h3>

                <a href="/catalogo/lentes">Descubrir →</a>

            </article>

        </div>

    </section>

    <!-- BANNER PROMOCIONAL -->

    <section class="promo-banner">

        <span>YOUR NEXT UPGRADE</span>

        <h2>Ready for what's next?</h2>

        <p>La tecnología que buscás está en NEX.</p>

        <a href="/catalogo">Explorar catálogo →</a>

    </section>

    <!-- BENEFICIOS -->

    <section class="benefits">

        <div class="benefit-item">

            <span>01</span>

            <h3>Envíos a todo Paraguay</h3>

            <p>Recibí tus productos donde estés.</p>

        </div>

        <div class="benefit-item">

            <span>02</span>

            <h3>Atención personalizada</h3>

            <p>Estamos para ayudarte a elegir.</p>

        </div>

        <div class="benefit-item">

            <span>03</span>

            <h3>Innovación constante</h3>

            <p>Descubrí nuevas formas de conectarte.</p>

        </div>

    </section>

</main>

@endsection