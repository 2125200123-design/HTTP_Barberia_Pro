@extends('Plantilla.plantilla')

@section('title', isset($producto)
    ? __('messages.products.edit_product')
    : 'Agregar producto'
)

@section('content')

<div class="mb-8">

    <h2 class="text-3xl font-bold text-amber-400">

        @if(isset($producto))
            {{ __('messages.products.edit_product') }}
        @else
            Agregar producto
        @endif

    </h2>

    <p class="text-zinc-400">

        @if(isset($producto))
            {{ __('messages.products.edit_product_description') }}
        @else
            Completa los datos para agregar un nuevo producto.
        @endif

    </p>

</div>


@if($errors->any())

<div class="mb-6 rounded-xl border border-red-600/40 bg-red-500/10 px-4 py-3 text-red-300">

    <ul class="list-disc list-inside">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif


<div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-8">

    {{--

        Si existe producto:
        UPDATE

        Si no existe:
        STORE

    --}}

    <form
        action="{{ isset($producto)
            ? route('productos.update', $producto->producto_id)
            : route('productos.store')
        }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >

        @csrf

        @if(isset($producto))
            @method('PUT')
        @endif


        {{-- DATOS DEL PRODUCTO --}}

        <div class="grid md:grid-cols-2 gap-6">

            {{-- NOMBRE --}}

            <div>

                <label class="block text-zinc-300 mb-2">
                    {{ __('messages.products.name') }}
                </label>

                <input
                    type="text"
                    name="nombre"
                    value="{{ old('nombre', isset($producto) ? $producto->nombre : '') }}"
                    required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white"
                >

            </div>


            {{-- CATEGORÍA --}}

            <div>

                <label class="block text-zinc-300 mb-2">
                    {{ __('messages.products.category') }}
                </label>

                <input
                    type="text"
                    name="categoria"
                    value="{{ old('categoria', isset($producto) ? $producto->categoria : '') }}"
                    required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white"
                >

            </div>


            {{-- PRECIO --}}

            <div>

                <label class="block text-zinc-300 mb-2">
                    {{ __('messages.products.price') }}
                </label>

                <input
                    type="number"
                    name="precio"
                    step="0.01"
                    min="0"
                    value="{{ old('precio', isset($producto) ? $producto->precio : '') }}"
                    required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white"
                >

            </div>


            {{-- EXISTENCIA --}}

            <div>

                <label class="block text-zinc-300 mb-2">
                    {{ __('messages.products.stock') }}
                </label>

                <input
                    type="number"
                    name="existencia"
                    min="0"
                    value="{{ old('existencia', isset($producto) ? $producto->existencia : '') }}"
                    required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white"
                >

            </div>

        </div>


        {{-- IMÁGENES --}}

        <div class="grid md:grid-cols-3 gap-6">


            {{-- IMAGEN 1 --}}

            <div>

                <label class="block text-zinc-300 mb-2">
                    {{ __('messages.products.main_image') }}
                </label>


                @if(isset($producto) && !empty($producto->imagen1))

                    <img
                        src="http://127.0.0.1:8000/img/Productos/{{ $producto->imagen1 }}"
                        class="w-full h-48 object-cover rounded-xl mb-3"
                    >

                @endif


                <input
                    type="file"
                    name="imagen1"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white"
                >

            </div>


            {{-- IMAGEN 2 --}}

            <div>

                <label class="block text-zinc-300 mb-2">
                    {{ __('messages.products.image_2') }}
                </label>


                @if(isset($producto) && !empty($producto->imagen2))

                    <img
                        src="http://127.0.0.1:8000/img/Productos/{{ $producto->imagen2 }}"
                        class="w-full h-48 object-cover rounded-xl mb-3"
                    >

                @endif


                <input
                    type="file"
                    name="imagen2"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white"
                >

            </div>


            {{-- IMAGEN 3 --}}

            <div>

                <label class="block text-zinc-300 mb-2">
                    {{ __('messages.products.image_3') }}
                </label>


                @if(isset($producto) && !empty($producto->imagen3))

                    <img
                        src="http://127.0.0.1:8000/img/Productos/{{ $producto->imagen3 }}"
                        class="w-full h-48 object-cover rounded-xl mb-3"
                    >

                @endif


                <input
                    type="file"
                    name="imagen3"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white"
                >

            </div>

        </div>


        {{-- BOTONES --}}

        <div class="flex justify-between">

            <a
                href="{{ route('productos.index') }}"
                class="btn btn-secondary"
            >
                {{ __('messages.products.cancel') }}
            </a>


            <button
                type="submit"
                class="btn btn-primary hover:bg-amber-400"
            >

                @if(isset($producto))
                    {{ __('messages.products.save_changes') }}
                @else
                    Agregar producto
                @endif

            </button>

        </div>

    </form>

</div>

@endsection