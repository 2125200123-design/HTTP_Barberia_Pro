<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ControladorCarrito extends Controller
{
    private $api = 'http://127.0.0.1:8000/api';

    public function add(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|integer',
            'qty' => 'required|integer|min:1',
        ]);

        $productoId = (int) $request->input('producto_id');
        $cantidad = (int) $request->input('qty');

        $response = Http::get(
            $this->api . '/productos/' . $productoId
        );

        if (!$response->successful()) {

            return back()->with(
                'error',
                'No se pudo obtener el producto desde la API.'
            );
        }

        $producto = $response->json();

        $cart = session('cart', []);

        $encontrado = false;

        foreach ($cart as &$item) {

            if ((int) $item['producto_id'] === $productoId) {

                $item['qty'] += $cantidad;

                $encontrado = true;

                break;
            }
        }

        if (!$encontrado) {

            $cart[] = [
                'producto_id' => $producto['producto_id'],
                'name' => $producto['nombre'],
                'price' => (float) $producto['precio'],
                'qty' => $cantidad,
                'imagen1' => $producto['imagen1'] ?? null,
            ];
        }

        session(['cart' => $cart]);

        return redirect('/carrito')
            ->with(
                'success',
                'Producto agregado al carrito.'
            );
    }

    public function index()
    {
        $cart = session('cart', []);

        $subtotal = 0;

        foreach ($cart as $item) {

            $subtotal +=
                $item['price'] * $item['qty'];
        }

        $iva = round(
            $subtotal * 0.16,
            2
        );

        $total = round(
            $subtotal + $iva,
            2
        );

        return view(
            'pagos.carrito',
            compact(
                'cart',
                'subtotal',
                'iva',
                'total'
            )
        );
    }

    public function confirmarEfectivo(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/carrito')
                ->with('error', 'El carrito está vacío.');
        }

        session()->forget('cart');

        return redirect('/pagos')
            ->with('success', 'Pago en efectivo confirmado correctamente.');
    }

    public function update(Request $request, $producto_id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);

        foreach ($cart as &$item) {

            if (
                (int) $item['producto_id']
                ===
                (int) $producto_id
            ) {

                $item['qty'] =
                    (int) $request->input('qty');

                break;
            }
        }

        session(['cart' => $cart]);

        return redirect('/carrito')
            ->with(
                'success',
                'Cantidad actualizada correctamente.'
            );
    }

    public function remove($producto_id)
    {
        $cart = session('cart', []);

        $cart = array_filter(
            $cart,
            function ($item) use ($producto_id) {

                return
                    (int) $item['producto_id']
                    !==
                    (int) $producto_id;
            }
        );

        session([
            'cart' => array_values($cart)
        ]);

        return redirect('/carrito')
            ->with(
                'success',
                'Producto eliminado del carrito.'
            );
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect('/carrito')
            ->with(
                'success',
                'Carrito vaciado correctamente.'
            );
    }
}