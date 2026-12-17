{{-- =====================================================

ARCHIVO: resources/views/catalogo.blade.php

REEMPLAZAR TODO EL CONTENIDO

===================================================== --}}

@extends('layouts.app')

@section('title', 'Catálogo | NEX')

@section('content')

@php

    $products = [

        [

            'name' => 'NEX One Pro',

            'category' => 'SMARTPHONES',

            'description' => 'Diseño premium. Rendimiento extraordinario.',

            'query' => 'phone_color',

            'images' => [

                'silver' => 'images/celulares/nex-one-pro-silver.png',

                'blue' => 'images/celulares/nex-one-pro-blue.png',

                'black' => 'images/celulares/nex-one-pro-black.png',

            ],

        ],

        [

            'name' => 'NEX Tab Pro',

            'category' => 'TABLETS',

            'description' => 'Creatividad y productividad sin límites.',

            'query' => 'tablet_color',

            'images' => [

                'silver' => 'images/tablets/nex-tab-pro-silver.png',

                'blue' => 'images/tablets/nex-tab-pro-blue.png',

                'black' => 'images/tablets/nex-tab-pro-black.png',

            ],

        ],

        [

            'name' => 'NEX Vision',

            'category' => 'SMART GLASSES',

            'description' => 'Una nueva perspectiva de la tecnología.',

            'query' => 'glasses_color',

            'images' => [

                'silver' => 'images/glasses/nex-vision-silver.png',

                'blue' => 'images/glasses/nex-vision-blue.png',

                'black' => 'images/glasses/nex-vision-black.png',

            ],

        ],

    ];

    $colors = [

        'silver' => [

            'name' => 'Silver',

            'hex' => '#C8C8C8',

        ],

        'blue' => [

            'name' => 'Midnight Blue',

            'hex' => '#253B59',

        ],

        'black' => [

            'name' => 'Black',

            'hex' => '#202020',

        ],

    ];

    $selectedCategory = request('categoria', 'all');

$visibleProducts = array_filter($products, function ($product) use ($selectedCategory) {
    if ($selectedCategory === 'all') {
        return true;
    }

    return strtolower(str_replace(' ', '-', $product['category'])) === $selectedCategory;
});

@endphp

<main class="catalog-page">

    <section class="catalog-header">

        <span>DISCOVER NEX</span>

        <h1>Find your next device.</h1>

        <p>Explorá nuestra colección de tecnología e innovación.</p>

    </section>

    <section class="catalog-content">

<div class="catalog-filters">
    <a href="{{ request()->fullUrlWithQuery(['categoria' => 'all']) }}"
    class="{{ $selectedCategory === 'all' ? 'active' : '' }}">
        Todos
    </a>

    <a href="{{ request()->fullUrlWithQuery(['categoria' => 'smartphones']) }}"
    class="{{ $selectedCategory === 'smartphones' ? 'active' : '' }}">
        Smartphones
    </a>

    <a href="{{ request()->fullUrlWithQuery(['categoria' => 'tablets']) }}"
    class="{{ $selectedCategory === 'tablets' ? 'active' : '' }}">
        Tablets
    </a>

    <a href="{{ request()->fullUrlWithQuery(['categoria' => 'smart-glasses']) }}"
    class="{{ $selectedCategory === 'smart-glasses' ? 'active' : '' }}">
        Smart Glasses
    </a>
</div>

        <div class="catalog-grid">

            @foreach ($visibleProducts as $index => $product)

                @php

                    $selectedColor = request($product['query'], 'silver');

                    if (!array_key_exists($selectedColor, $colors)) {

                        $selectedColor = 'silver';

                    }

                @endphp

                <article

                    class="product-card"

                    id="{{ ['smartphones', 'tablets', 'smart-glasses'][$index] }}"

                >

                    <div class="product-image">

                        <img

                            src="{{ asset($product['images'][$selectedColor]) }}"

                            alt="{{ $product['name'] }} - {{ $colors[$selectedColor]['name'] }}"

                        >

                    </div>

                    <span>{{ $product['category'] }}</span>

                    <h3>{{ $product['name'] }}</h3>

                    <p>{{ $product['description'] }}</p>

                    <div class="color-selector">

                        <span class="color-label">

                            Color: <strong>{{ $colors[$selectedColor]['name'] }}</strong>

                        </span>

                        <div class="color-options">

                            @foreach ($colors as $colorKey => $color)

                                <a

                                    href="{{ request()->fullUrlWithQuery([$product['query'] => $colorKey]) }}"

                                    class="color-option {{ $selectedColor === $colorKey ? 'selected' : '' }}"

                                    style="--color: {{ $color['hex'] }};"

                                    title="{{ $color['name'] }}"

                                    aria-label="{{ $color['name'] }}"

                                ></a>

                            @endforeach

                        </div>

                    </div>

                    <div class="product-bottom">

                        <strong>Consultar precio</strong>

                        <a href="/contacto">Consultar →</a>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

</main>

@endsection

