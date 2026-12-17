@extends('layouts.app')

@section('title', 'Contacto | NEX')

@section('content')

<main class="contact-page">

    {{-- HERO --}}

    <section class="contact-hero">

        <div class="contact-hero-content">

            <span>GET IN TOUCH / NEX SUPPORT</span>

            <h1>

                Let's talk<br>

                <span>technology.</span>

            </h1>

            <p>

                Estamos acá para ayudarte. Consultanos sobre nuestros

                productos, disponibilidad, características o cualquier

                otra información que necesites.

            </p>

            <a href="#contact-form" class="contact-hero-button">

                Enviar una consulta ↓

            </a>

        </div>

        <div class="contact-decoration">

            <div class="contact-orbit orbit-a"></div>

            <div class="contact-orbit orbit-b"></div>

            <div class="contact-orbit orbit-c"></div>

            <div class="contact-orbit-center">N</div>

        </div>

    </section>

    {{-- INFORMACIÓN DE CONTACTO --}}

    <section class="contact-info-section">

        <div class="contact-section-heading">

            <span>01 / CONTACT INFORMATION</span>

            <h2>We're here for you.</h2>

            <p>Elegí el medio que te resulte más cómodo.</p>

        </div>

        <div class="contact-info-grid">

            <article class="contact-info-card">

                <div class="contact-icon">↗</div>

                <span>WHATSAPP</span>

                <h3>Let's chat.</h3>

                <p>Contactanos directamente para consultas y disponibilidad.</p>

                <a href="https://wa.me/595992928305"

                   target="_blank"

                   rel="noopener noreferrer">

                    +595 992 928305 →

                </a>

            </article>

            <article class="contact-info-card">

                <div class="contact-icon">@</div>

                <span>EMAIL</span>

                <h3>Send us an email.</h3>

                <p>Escribinos para consultas, información y atención al cliente.</p>

                <a href="mailto:info@nex.com">

                    info@nex.com →

                </a>

            </article>

            <article class="contact-info-card">

                <div class="contact-icon">◎</div>

                <span>SOCIAL MEDIA</span>

                <h3>Follow NEX.</h3>

                <p>Descubrí novedades, productos y contenido de nuestra marca.</p>

                <a href="https://www.instagram.com/nexoficialpy/"

                   target="_blank"

                   rel="noopener noreferrer">

                    @nexoficialpy →

                </a>

            </article>

        </div>

    </section>

    {{-- FORMULARIO --}}

    <section class="contact-form-section" id="contact-form">

        <div class="contact-form-intro">

            <span>02 / SEND A MESSAGE</span>

            <h2>How can we<br>help you?</h2>

            <p>

                Completá el formulario y contanos qué necesitás.

                Nuestro equipo estará encantado de ayudarte.

            </p>

            <div class="contact-form-note">

                <span>✳</span>

                <p>We believe every great connection starts with a conversation.</p>

            </div>

        </div>

        <form class="nex-contact-form"

              action="https://formsubmit.co/info@nex.com"

              method="POST">

            <input type="hidden" name="_subject" value="Nueva consulta desde NEX">

            <input type="hidden" name="_captcha" value="true">

            <input type="hidden" name="_template" value="table">

            <div class="form-row">

                <div class="form-group">

                    <label for="name">Nombre completo</label>

                    <input

                        type="text"

                        id="name"

                        name="name"

                        placeholder="Tu nombre"

                        required

                    >

                </div>

                <div class="form-group">

                    <label for="email">Correo electrónico</label>

                    <input

                        type="email"

                        id="email"

                        name="email"

                        placeholder="tu@email.com"

                        required

                    >

                </div>

            </div>

            <div class="form-group">

                <label for="subject">Motivo de consulta</label>

                <select id="subject" name="subject" required>

                    <option value="" disabled selected>

                        Seleccioná una opción

                    </option>

                    <option value="Consulta sobre smartphones">

                        Smartphones

                    </option>

                    <option value="Consulta sobre tablets">

                        Tablets

                    </option>

                    <option value="Consulta sobre smart glasses">

                        Smart Glasses

                    </option>

                    <option value="Disponibilidad y precios">

                        Disponibilidad y precios

                    </option>

                    <option value="Otra consulta">

                        Otra consulta

                    </option>

                </select>

            </div>

            <div class="form-group">

                <label for="message">Tu mensaje</label>

                <textarea

                    id="message"

                    name="message"

                    rows="6"

                    placeholder="Contanos cómo podemos ayudarte..."

                    required

                ></textarea>

            </div>

            <button type="submit" class="contact-submit">

                Enviar mensaje ↗

            </button>

            <p class="form-disclaimer">

                Al enviar este formulario, aceptás que NEX utilice

                tus datos para responder a tu consulta.

            </p>

        </form>

    </section>

    {{-- REDES SOCIALES --}}

    <section class="contact-social">

        <span>03 / FOLLOW OUR JOURNEY</span>

        <h2>Stay connected.</h2>

        <p>

            La innovación nunca se detiene. Seguinos y descubrí

            todo lo que tenemos preparado.

        </p>

        <div class="contact-social-links">

            <a href="https://www.instagram.com/nexoficialpy/"

               target="_blank"

               rel="noopener noreferrer">

                Instagram ↗

            </a>

            <a href="https://www.facebook.com/nexoficialpy/"

               target="_blank"

               rel="noopener noreferrer">

                Facebook ↗

            </a>

        </div>

    </section>

    {{-- CIERRE --}}

    <section class="contact-final">

        <span>WE'RE JUST ONE MESSAGE AWAY</span>

        <h2>Let's create<br>what's next.</h2>

        <a href="https://wa.me/595992928305"

           target="_blank"

           rel="noopener noreferrer">

            Contact NEX ↗

        </a>

    </section>

</main>

@endsection