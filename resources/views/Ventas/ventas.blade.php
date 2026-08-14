@extends('Plantilla.plantilla')

@section('title', __('messages.sales.title'))

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-0">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-amber-400">{{ __('messages.sales.title') }}</h2>
            <a href="#" class="btn btn-primary hover:bg-amber-400">{{ __('messages.sales.new_sale') }}</a>
        </div>

        <div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-4 overflow-x-auto">
            <table class="min-w-full text-left text-white">
                <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="py-3 px-3">{{ __('messages.sales.id') }}</th>
                        <th class="py-3 px-3">{{ __('messages.sales.date') }}</th>
                        <th class="py-3 px-3">{{ __('messages.sales.subtotal') }}</th>
                        <th class="py-3 px-3">{{ __('messages.sales.discount') }}</th>
                        <th class="py-3 px-3">{{ __('messages.sales.total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr class="border-b border-zinc-800">
                            <td class="py-3 px-3">{{ $venta->venta_id }}</td>
                            <td class="py-3 px-3">{{ date('d/m/Y', strtotime($venta->fecha)) }}</td>
                            <td class="py-3 px-3">${{ number_format($venta->subtotal, 2) }}</td>
                            <td class="py-3 px-3">${{ number_format($venta->descuento ?? 0, 2) }}</td>
                            <td class="py-3 px-3 font-semibold text-amber-400">${{ number_format($venta->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-6 px-3 text-zinc-400" colspan="5">{{ __('messages.sales.no_sales') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
