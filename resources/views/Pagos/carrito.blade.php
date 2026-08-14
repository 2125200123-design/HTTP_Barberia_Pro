@extends('Plantilla.plantilla')

@section('title', __('messages.cart.title'))

@section('content')

    <div class="space-y-8">

        {{-- ENCABEZADO --}}
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>
                <h2 class="text-4xl font-bold text-amber-400">
                    {{ __('messages.cart.title') }}
                </h2>

                <p class="text-zinc-400 mt-2">
                    {{ __('messages.cart.description') }}
                </p>
            </div>

            @if (count($cart) > 0)
                <form action="{{ url('/carrito/vaciar') }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger hover:bg-red-500">

                        Vaciar carrito

                    </button>

                </form>
            @endif

        </div>


        {{-- CARRITO --}}
        <div class="overflow-x-auto rounded-3xl border border-zinc-800 bg-zinc-900 p-6">

            <table class="min-w-full text-left text-white">

                <thead>

                    <tr class="border-b border-zinc-800">

                        <th class="py-4 px-3">
                            Producto
                        </th>

                        <th class="py-4 px-3">
                            Precio
                        </th>

                        <th class="py-4 px-3">
                            Cantidad
                        </th>

                        <th class="py-4 px-3">
                            IVA
                        </th>

                        <th class="py-4 px-3">
                            Subtotal
                        </th>

                        <th class="py-4 px-3">
                            Acción
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @if (count($cart) === 0)

                        <tr>

                            <td colspan="6" class="py-10 px-3 text-center text-zinc-400">

                                El carrito está vacío.

                            </td>

                        </tr>
                    @else
                        @foreach ($cart as $item)
                            @php

                                $itemSubtotal = $item['price'] * $item['qty'];

                                $itemIva = round($itemSubtotal * 0.16, 2);

                                $itemTotal = $itemSubtotal + $itemIva;

                            @endphp

                            <tr class="border-b border-zinc-800">

                                {{-- IMAGEN + NOMBRE --}}

                                <td class="py-4 px-3">
                                    <div class="flex items-center gap-4">

                                        @if (!empty($item['imagen1']))
                                            @php
                                                $imagenUrl = str_starts_with($item['imagen1'], 'http')
                                                    ? $item['imagen1']
                                                    : 'http://localhost:8000/img/Productos/' . $item['imagen1'];
                                            @endphp

                                            <img src="{{ $imagenUrl }}" alt="{{ $item['name'] }}"
                                                class="w-16 h-16 object-cover rounded-xl border border-zinc-700">
                                        @else
                                            <div
                                                class="w-16 h-16 rounded-xl bg-zinc-800 flex items-center justify-center text-zinc-500">

                                                Sin imagen

                                            </div>
                                        @endif

                                        <span class="font-medium">
                                            {{ $item['name'] }}
                                        </span>

                                    </div>

                                </td>



                                {{-- PRECIO --}}
                                <td class="py-4 px-3">

                                    ${{ number_format($item['price'], 2) }}

                                </td>


                                {{-- CANTIDAD --}}
                                <td class="py-4 px-3">

                                    <form action="{{ url('/carrito/actualizar/' . $item['producto_id']) }}" method="POST"
                                        class="flex items-center gap-2">

                                        @csrf

                                        @method('PUT')

                                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1"
                                            class="w-20 rounded-lg bg-zinc-800 border border-zinc-700 text-white px-3 py-2">

                                        <button type="submit" class="btn btn-secondary">

                                            Actualizar

                                        </button>

                                    </form>

                                </td>


                                {{-- IVA --}}
                                <td class="py-4 px-3">

                                    ${{ number_format($itemIva, 2) }}

                                </td>


                                {{-- SUBTOTAL --}}
                                <td class="py-4 px-3 font-semibold text-amber-400">

                                    ${{ number_format($itemSubtotal, 2) }}

                                </td>


                                {{-- ELIMINAR --}}
                                <td class="py-4 px-3">

                                    <form action="{{ url('/carrito/eliminar/' . $item['producto_id']) }}" method="POST">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger hover:bg-red-500">

                                            Eliminar

                                        </button>

                                    </form>

                                </td>

                            </tr>
                        @endforeach

                    @endif

                </tbody>

            </table>

        </div>


        {{-- RESUMEN --}}
        @if (count($cart) > 0)
            <div class="grid gap-6 md:grid-cols-2">

                <div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-6">

                    <h3 class="text-xl font-semibold text-white mb-4">
                        Resumen del carrito
                    </h3>

                    <div class="space-y-4 text-zinc-300">

                        <div class="flex justify-between">

                            <span>
                                Subtotal
                            </span>

                            <span>
                                ${{ number_format($subtotal, 2) }}
                            </span>

                        </div>


                        <div class="flex justify-between">

                            <span>
                                IVA (16%)
                            </span>

                            <span>
                                ${{ number_format($iva, 2) }}
                            </span>

                        </div>


                        <div class="border-t border-zinc-800 pt-4 flex justify-between">

                            <span class="font-semibold text-white">
                                Total
                            </span>

                            <span class="font-bold text-2xl text-amber-400">
                                ${{ number_format($total, 2) }}
                            </span>

                        </div>

                    </div>

                </div>


                <div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-6">

                    <h3 class="text-xl font-semibold text-white mb-4">
                        Carrito de compras
                    </h3>

                    <p class="text-zinc-400 mb-6">
                        Revisa los productos y sus cantidades antes de continuar.
                    </p>

                    <a href="/productos" class="btn btn-primary hover:bg-amber-400 w-full text-center">

                        Seguir comprando

                    </a>

                    @if (count($cart) > 0)
                        <form action="{{ route('carrito.efectivo') }}" method="POST">
                            @csrf

                            <button type="submit" class="btn btn-primary hover:bg-amber-400 w-full text-center">
                                Confirmar pago en efectivo
                            </button>
                        </form>
                    @endif

                </div>

            </div>
        @endif

    </div>

@endsection
