@extends('layouts.app')

@section('title', 'Nosotros | NEX')

@section('content')

<main class="about-page">

    {{-- HERO --}}

    <section class="about-hero">

        <div class="about-hero-content">

            <span class="about-eyebrow">ABOUT NEX / 001</span>

            <h1>
                We don't just<br>
                create technology.<br>
                <span>We redefine it.</span>
            </h1>

            <p>
                Somos NEX. Una marca creada para conectar innovación,
                diseño y tecnología en una experiencia diferente.
            </p>

            <a href="#our-story" class="about-hero-link">
                Conocé nuestra historia ↓
            </a>

        </div>

        <div class="about-hero-decoration">
            <div class="about-orbit orbit-one"></div>
            <div class="about-orbit orbit-two"></div>
            <div class="about-orbit orbit-three"></div>
            <div class="about-orbit-center">N</div>
        </div>

        <div class="about-hero-footer">
            <span>TECHNOLOGY</span>
            <span>DESIGN</span>
            <span>INNOVATION</span>
            <span>EST. 2026</span>
        </div>

    </section>


    {{-- INTRODUCCIÓN --}}

    <section class="about-intro" id="our-story">

        <div class="about-intro-label">
            <span>01 / WHO WE ARE</span>
        </div>

        <div class="about-intro-content">

            <h2>
                The next generation<br>
                starts <span>here.</span>
            </h2>

            <p>
                NEX nace de una idea: la tecnología debe evolucionar
                constantemente para transformar nuestra manera de vivir,
                trabajar y conectarnos.
            </p>

            <p>
                Creamos una propuesta tecnológica que combina estética,
                funcionalidad e innovación. Cada producto representa
                nuestra búsqueda de experiencias más simples,
                inteligentes y extraordinarias.
            </p>

        </div>

    </section>


    {{-- FILOSOFÍA --}}

    <section class="about-philosophy">

        <div class="philosophy-content">

            <span>OUR PHILOSOPHY</span>

            <h2>
                Innovation is<br>
                not optional.<br>
                <span>It's our mindset.</span>
            </h2>

            <p>
                Creemos que el futuro no se espera, se construye.
                Por eso nuestra filosofía se basa en cuestionar lo
                convencional, explorar nuevas posibilidades y
                transformar ideas en experiencias.
            </p>

        </div>

        <div class="philosophy-number">
            <span>01</span>
            <div></div>
            <span>∞</span>
        </div>

    </section>


    {{-- MISIÓN Y VISIÓN --}}

    <section class="about-purpose">

        <div class="purpose-card">

            <span>02 / OUR MISSION</span>

            <h2>Our Mission.</h2>

            <p>
                Acercar la innovación tecnológica a las personas
                mediante productos que integren diseño, funcionalidad
                y experiencias intuitivas, contribuyendo a una
                relación más inteligente con la tecnología.
            </p>

        </div>

        <div class="purpose-card purpose-dark">

            <span>03 / OUR VISION</span>

            <h2>Our Vision.</h2>

            <p>
                Convertirnos en una marca tecnológica reconocida
                por su creatividad, innovación y capacidad de
                anticiparse a las necesidades de una sociedad
                en constante evolución.
            </p>

        </div>

    </section>


    {{-- VALORES --}}

    <section class="about-values">

        <div class="about-section-heading">

            <span>04 / WHAT DEFINES US</span>

            <h2>
                Built on ideas.<br>
                Driven by <span>innovation.</span>
            </h2>

        </div>

        <div class="values-grid">

            <article class="value-card">
                <span class="value-number">01</span>
                <div class="value-icon">✳</div>
                <h3>Innovation</h3>
                <p>
                    Buscamos constantemente nuevas formas
                    de transformar la tecnología.
                </p>
            </article>

            <article class="value-card">
                <span class="value-number">02</span>
                <div class="value-icon">◈</div>
                <h3>Design</h3>
                <p>
                    Creemos que la estética y la funcionalidad
                    deben coexistir.
                </p>
            </article>

            <article class="value-card">
                <span class="value-number">03</span>
                <div class="value-icon">◎</div>
                <h3>Experience</h3>
                <p>
                    Cada interacción debe ser intuitiva,
                    práctica y significativa.
                </p>
            </article>

            <article class="value-card">
                <span class="value-number">04</span>
                <div class="value-icon">↗</div>
                <h3>Evolution</h3>
                <p>
                    Crecemos, aprendemos y evolucionamos
                    junto con la tecnología.
                </p>
            </article>

        </div>

    </section>


    {{-- PRODUCTOS --}}

    <section class="about-products">

        <div class="about-products-heading">

            <span>05 / THE NEX ECOSYSTEM</span>

            <h2>One vision.<br>Multiple possibilities.</h2>

            <p>
                Tres categorías. Una misma filosofía:
                llevar la tecnología un paso más allá.
            </p>

        </div>

        <div class="about-products-grid">

            <a href="/catalogo/celulares" class="about-product">
                <div class="about-product-number">01</div>
                <h3>Smartphones</h3>
                <span>Discover NEX One Pro ↗</span>
            </a>

            <a href="/catalogo/tablets" class="about-product">
                <div class="about-product-number">02</div>
                <h3>Tablets</h3>
                <span>Discover NEX Tab Pro ↗</span>
            </a>

            <a href="/catalogo/lentes" class="about-product">
                <div class="about-product-number">03</div>
                <h3>Smart Glasses</h3>
                <span>Discover NEX Vision ↗</span>
            </a>

        </div>

    </section>


    {{-- CIERRE --}}

    <section class="about-final">

        <span>THE FUTURE ISN'T WAITING.</span>

        <h2>
            Technology.<br>
            Reimagined.
        </h2>

        <p>Welcome to NEX.</p>

        <a href="/catalogo">Explore our products ↗</a>

    </section>

</main>

@endsection