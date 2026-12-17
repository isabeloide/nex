<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/catalogo', function () {
    return view('catalogo');
});

/* =====================================================

ARCHIVO: routes/web.php

AGREGAR ESTA RUTA

===================================================== */

Route::get('/catalogo/celulares', function () {

    return view('celulares');

});

/* =====================================================

ARCHIVO: routes/web.php

AGREGAR ESTA RUTA SIN BORRAR LAS ANTERIORES

===================================================== */

Route::get('/catalogo/tablets', function () {

    return view('tablets');

});

/* =====================================================

ARCHIVO: routes/web.php

AGREGAR ESTA RUTA SIN BORRAR LAS ANTERIORES

===================================================== */

Route::get('/catalogo/lentes', function () {

    return view('lentes');

});

Route::get('/nosotros', function () {
    return view('nosotros');
});

Route::get('/contacto', function () {
    return view('contacto');
});

use App\Http\Controllers\CartController;

Route::get('/carrito', [CartController::class, 'index'])->name('carrito.index');

Route::post('/carrito/agregar', [CartController::class, 'add'])->name('carrito.add');

Route::post('/carrito/actualizar/{key}', [CartController::class, 'update'])->name('carrito.update');

Route::post('/carrito/eliminar/{key}', [CartController::class, 'remove'])->name('carrito.remove');

Route::post('/carrito/vaciar', [CartController::class, 'clear'])->name('carrito.clear');