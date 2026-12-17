<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    private function products()
    {
        return [
            'nex-one-pro' => [
                'name' => 'NEX One Pro',
                'category' => 'Smartphone',
                'price' => 450,
                'image' => 'images/celulares/nex-one-pro-silver.png',
                'colors' => [
                    'silver' => 'Plateado',
                    'blue' => 'Azul oscuro',
                    'black' => 'Negro',
                ],
            ],

            'nex-tab-pro' => [
                'name' => 'NEX Tab Pro',
                'category' => 'Tablet',
                'price' => 600,
                'image' => 'images/tablets/nex-tab-pro-silver.png',
                'colors' => [
                    'silver' => 'Plateado',
                    'blue' => 'Azul oscuro',
                    'black' => 'Negro',
                ],
            ],

            'nex-vision' => [
                'name' => 'NEX Vision',
                'category' => 'Smart Glasses',
                'price' => 300,
                'image' => 'images/glasses/nex-vision-black.png',
                'colors' => [
                    'silver' => 'Plateado',
                    'blue' => 'Azul oscuro',
                    'black' => 'Negro',
                ],
            ],
        ];
    }

    public function index()
    {
        $cart = session()->get('cart', []);

        return view('carrito', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product' => 'required|string',
            'color' => 'required|string',
        ]);

        $products = $this->products();
        $id = $request->product;
        $color = $request->color;

        if (!isset($products[$id]) || !isset($products[$id]['colors'][$color])) {
            return redirect()->back();
        }

        $cart = session()->get('cart', []);

        $key = $id . '-' . $color;

        if (isset($cart[$key])) {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key] = [
                'id' => $id,
                'name' => $products[$id]['name'],
                'category' => $products[$id]['category'],
                'price' => $products[$id]['price'],
                'image' => str_replace(
                    ['silver', 'blue', 'black'],
                    [$color, $color, $color],
                    $products[$id]['image']
                ),
                'color' => $products[$id]['colors'][$color],
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('carrito.index');
    }

    public function update(Request $request, $key)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('carrito.index');
    }

    public function remove($key)
    {
        $cart = session()->get('cart', []);

        unset($cart[$key]);

        session()->put('cart', $cart);

        return redirect()->route('carrito.index');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('carrito.index');
    }
}
