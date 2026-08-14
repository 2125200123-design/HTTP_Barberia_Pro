@extends('Plantilla.plantilla')

@section('title', 'Productos')

@section('content')

    <div class="mb-10 rounded-3xl overflow-hidden border border-zinc-800 relative">
        <div class="absolute inset-0 bg-black/60 flex items-center">
            <div class="max-w-xl ml-10">
                <div class="w-24 h-1 bg-amber-400 rounded-full"></div>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">

        <div>
            <h2 class="text-3xl font-bold text-amber-400">
                {{ __('messages.products.title1') }}
            </h2>

            <p class="text-zinc-400 mt-2">
                {{ __('messages.products.description1') }}
            </p>
        </div>

        @if (session('role') === 'gerente' || session('role') === 'administrador')
            <a href="{{ route('productos.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-amber-400 px-5 py-3 font-bold text-black hover:bg-amber-300 transition">
                + Agregar producto
            </a>
        @endif

    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-emerald-600/40 bg-emerald-500/10 px-4 py-3 text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-600/40 bg-red-500/10 px-4 py-3 text-red-300">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        @forelse($productos as $producto)

            @php
                $imagenes = collect([
                    $producto['imagen1'] ?? null,
                    $producto['imagen2'] ?? null,
                    $producto['imagen3'] ?? null,
                ])->filter();

                $totalImagenes = $imagenes->count();
            @endphp

            <div
                class="bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-800 hover:border-amber-500 transition duration-300">

                <div class="relative overflow-hidden h-[300px]">

                    <div class="flex transition-transform duration-500 slider">

                        @foreach ($imagenes as $imagen)
                            <img src="http://localhost:8000/img/Productos/{{ $imagen }}"
                                class="w-full h-[300px] object-cover shrink-0" alt="{{ $producto['nombre'] }}">
                        @endforeach

                    </div>

                    @if ($totalImagenes > 1)
                        <button type="button"
                            class="prev absolute left-2 top-1/2 -translate-y-1/2 bg-black/70 text-white rounded-full w-8 h-8 flex justify-center items-center">
                            ❮
                        </button>

                        <button type="button"
                            class="next absolute right-2 top-1/2 -translate-y-1/2 bg-black/70 text-white rounded-full w-8 h-8 flex justify-center items-center">
                            ❯
                        </button>
                    @endif

                </div>

                <div class="p-5">

                    <h3 class="text-2xl font-bold text-white">
                        {{ $producto['nombre'] }}
                    </h3>

                    <p class="text-zinc-400 mt-2">
                        {{ __('messages.products.category') }}:
                        {{ $producto['categoria'] }}
                    </p>

                    <p class="text-zinc-400">
                        {{ __('messages.products.stock') }}:
                        {{ $producto['existencia'] }}
                    </p>

                    <p class="text-amber-400 text-lg font-semibold mt-2">
                        ${{ number_format($producto['precio'], 2) }}
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">

                        <form action="{{ url('/carrito/agregar') }}" method="POST">

                            @csrf

                            <input type="hidden" name="producto_id" value="{{ $producto['producto_id'] }}">

                            <input type="hidden" name="name" value="{{ $producto['nombre'] }}">

                            <input type="hidden" name="price" value="{{ $producto['precio'] }}">

                            <input type="hidden" name="qty" value="1">

                            <input type="hidden" name="imagen1"
                                value="http://localhost:8000/img/Productos/{{ $producto['imagen1'] ?? '' }}">

                            <button type="submit" class="btn btn-primary hover:bg-amber-400">

                                {{ __('messages.products.add_to_cart') }}

                            </button>

                        </form>

                        @if (session('role') === 'gerente' || session('role') === 'administrador')
                            <a href="{{ route('productos.edit', $producto['producto_id']) }}"
                                class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-white font-semibold hover:bg-blue-500 transition">
                                Editar
                            </a>

                            <form action="{{ route('productos.destroy', $producto['producto_id']) }}" method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2 text-white font-semibold hover:bg-red-500 transition">
                                    Eliminar
                                </button>
                            </form>
                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="md:col-span-4 rounded-3xl border border-zinc-800 bg-zinc-900 p-8 text-center text-zinc-400">

                {{ __('messages.products.empty1') }}

            </div>

        @endforelse

    </div>

    @push('scripts')
        <script>
            document.querySelectorAll('.relative.overflow-hidden').forEach(function(card) {

                const slider = card.querySelector('.slider');

                if (!slider) return;

                const images = slider.querySelectorAll('img');

                if (images.length <= 1) return;

                let index = 0;

                const prev = card.querySelector('.prev');
                const next = card.querySelector('.next');

                slider.style.width = `${images.length * 100}%`;

                images.forEach(function(img) {
                    img.style.width = `${100 / images.length}%`;
                });

                function actualizar() {

                    slider.style.transform =
                        `translateX(-${index * (100 / images.length)}%)`;

                }

                next.addEventListener('click', function() {

                    index++;

                    if (index >= images.length) {
                        index = 0;
                    }

                    actualizar();

                });

                prev.addEventListener('click', function() {

                    index--;

                    if (index < 0) {
                        index = images.length - 1;
                    }

                    actualizar();

                });

                setInterval(function() {

                    index++;

                    if (index >= images.length) {
                        index = 0;
                    }

                    actualizar();

                }, 4000);

            });
        </script>
    @endpush

@endsection
