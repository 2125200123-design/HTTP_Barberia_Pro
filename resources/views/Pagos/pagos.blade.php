@extends('Plantilla.plantilla')

@section('title', 'Pagos')

@section('content')

<div class="max-w-7xl mx-auto px-4">

    <h2 class="text-3xl font-bold text-amber-400 mb-6">
        Gestión de pagos
    </h2>


    <div class="grid md:grid-cols-3 gap-6 mb-10">


        <div class="bg-zinc-900 rounded-3xl border border-zinc-800 p-6">

            <h3 class="text-white text-lg">
                Ingresos totales
            </h3>

            <p class="text-2xl font-bold text-green-400">
                ${{ number_format($ventas->sum('total'),2) }}
            </p>

        </div>



        <div class="bg-zinc-900 rounded-3xl border border-zinc-800 p-6">

            <h3 class="text-white text-lg">
                Pagos pendientes
            </h3>

            <p class="text-2xl font-bold text-yellow-400">

                ${{ number_format(
                    $ventas->where('estado_pago','Pendiente')->sum('total'),
                    2
                ) }}

            </p>

        </div>



        <div class="bg-zinc-900 rounded-3xl border border-zinc-800 p-6">

            <h3 class="text-white text-lg">
                Pagos realizados
            </h3>

            <p class="text-2xl font-bold text-green-400">

                ${{ number_format(
                    $ventas->where('estado_pago','Pagado')->sum('total'),
                    2
                ) }}

            </p>

        </div>


    </div>



    <div class="bg-zinc-900 rounded-3xl border border-zinc-800 p-6 overflow-x-auto">


        <table class="min-w-full text-white">


            <thead>

                <tr class="border-b border-zinc-800">

                    <th class="px-4 py-3 text-left">
                        Venta
                    </th>


                    <th class="px-4 py-3 text-left">
                        Cliente
                    </th>


                    <th class="px-4 py-3 text-left">
                        Fecha
                    </th>


                    <th class="px-4 py-3 text-left">
                        Método
                    </th>


                    <th class="px-4 py-3 text-left">
                        Estado
                    </th>


                    <th class="px-4 py-3 text-left">
                        Total
                    </th>


                </tr>


            </thead>



            <tbody>


            @forelse($ventas as $venta)


                <tr class="border-b border-zinc-800">


                    <td class="px-4 py-3">
                        #{{ $venta->venta_id }}
                    </td>


                    <td class="px-4 py-3">

                        @if($venta->cliente)

                            {{ 
                                $venta->cliente->nombre .
                                ' ' .
                                $venta->cliente->apellido_p
                            }}

                        @else

                            Cliente

                        @endif

                    </td>


                    <td class="px-4 py-3">

                        {{ date(
                            'd/m/Y',
                            strtotime($venta->fecha)
                        ) }}

                    </td>


                    <td class="px-4 py-3">

                        @if($venta->metodo_pago == 'PayPal')

                            <span class="text-blue-400">
                                PayPal
                            </span>

                        @else

                            <span class="text-green-400">
                                Efectivo
                            </span>

                        @endif

                    </td>


                    <td class="px-4 py-3">


                        @if($venta->estado_pago == 'Pagado')

                            <span class="text-green-400">
                                Pagado
                            </span>

                        @else

                            <span class="text-yellow-400">
                                Pendiente
                            </span>

                        @endif


                    </td>



                    <td class="px-4 py-3 font-bold text-amber-400">

                        ${{ number_format($venta->total,2) }}

                    </td>


                </tr>


            @empty


                <tr>

                    <td colspan="6" class="py-6 text-zinc-400 text-center">

                        No hay pagos registrados.

                    </td>

                </tr>


            @endforelse


            </tbody>


        </table>


    </div>


</div>

@endsection