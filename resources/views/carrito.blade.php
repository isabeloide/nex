@extends('layouts.app')

@section('title', 'Shopping Bag | NEX')

@section('content')

@php
    $subtotal = 0;

    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    $total = $subtotal;
@endphp

<main class="cart-page">

    <section class="cart-header">

        <span>YOUR NEX EXPERIENCE</span>

        <h1>Shopping bag.</h1>

        <p>Todo lo que necesitás, en un solo lugar.</p>

    </section>


    @if(count($cart) > 0)

        <section class="cart-content">

            <div class="cart-products">

                <div class="cart-products-heading">
                    <h2>Tu selección</h2>
                    <span>{{ count($cart) }} productos</span>
                </div>

                @foreach($cart as $key => $item)

                    <article class="cart-item">

                        <div class="cart-item-image">

                            <img
                                src="{{ asset($item['image']) }}"
                                alt="{{ $item['name'] }}"
                            >

                        </div>

                        <div class="cart-item-details">

                            <span>{{ $item['category'] }}</span>

                            <h3>{{ $item['name'] }}</h3>

                            <p>Color: {{ $item['color'] }}</p>

                            <strong>
                                ${{ number_format($item['price'], 2) }}
                            </strong>

                        </div>

                        <div class="cart-item-actions">

                            <form
                                action="{{ route('carrito.update', ['key' => $key]) }}"
                                method="POST"
                            >
                                @csrf

                                <label for="quantity-{{ $loop->index }}">
                                    Cantidad
                                </label>

                                <input
                                    type="number"
                                    id="quantity-{{ $loop->index }}"
                                    name="quantity"
                                    value="{{ $item['quantity'] }}"
                                    min="1"
                                    max="99"
                                    onchange="this.form.submit()"
                                >

                            </form>

                            <form
                                action="{{ route('carrito.remove', ['key' => $key]) }}"
                                method="POST"
                            >
                                @csrf

                                <button type="submit" class="remove-item">
                                    Eliminar
                                </button>

                            </form>

                        </div>

                        <div class="cart-item-total">

                            ${{ number_format($item['price'] * $item['quantity'], 2) }}

                        </div>

                    </article>

                @endforeach

                <form action="{{ route('carrito.clear') }}" method="POST">
                    @csrf

                    <button type="submit" class="clear-cart">
                        Vaciar carrito
                    </button>

                </form>

            </div>


            <aside class="cart-summary">

                <span>ORDER SUMMARY</span>

                <h2>Resumen del pedido</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong>${{ number_format($subtotal, 2) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Envío</span>
                    <strong>A confirmar</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <span>Total</span>
                    <strong>${{ number_format($total, 2) }}</strong>
                </div>

                @php
                    $message = "¡Hola NEX! Quisiera consultar por este pedido:\n\n";

                    foreach ($cart as $item) {
                        $message .= $item['name'] .
                            " - Color: " . $item['color'] .
                            " - Cantidad: " . $item['quantity'] .
                            " - Precio: $" . number_format($item['price'] * $item['quantity'], 2) .
                            "\n";
                    }

                    $message .= "\nTotal estimado: $" . number_format($total, 2);
                @endphp

                <a
                    href="https://wa.me/595992928305?text={{ urlencode($message) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="checkout-button"
                >
                    Consultar pedido ↗
                </a>

                <p class="cart-note">
                    El pedido será confirmado por nuestro equipo
                    a través de WhatsApp.
                </p>

                <a href="/catalogo" class="continue-shopping">
                    ← Seguir explorando
                </a>

            </aside>

        </section>

    @else

        <section class="empty-cart">

            <div class="empty-cart-icon">🛒</div>

            <h2>Tu carrito está vacío.</h2>

            <p>
                Parece que todavía no elegiste tu próximo dispositivo NEX.
            </p>

            <a href="/catalogo">
                Explorar productos →
            </a>

        </section>

    @endif


    <section class="cart-footer-banner">

        <span>THE NEX EXPERIENCE</span>

        <h2>Technology.<br>Reimagined.</h2>

        <p>Descubrí una nueva forma de experimentar la tecnología.</p>

    </section>

</main>

@endsection