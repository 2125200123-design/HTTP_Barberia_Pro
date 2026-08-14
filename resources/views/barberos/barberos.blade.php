@extends('Plantilla.plantilla')

@section('title', __('messages.barbers.title'))

@section('content')

    @php
        use App\Models\Empleado;

        if (!isset($barberos)) {
            $barberos = Empleado::where('rol', 'Barbero')->get();
        }
    @endphp

    <div class="mb-12">

        <h2 class="text-5xl font-bold text-white mb-4">
            {{ __('messages.barbers.subtitle') }}
        </h2>

        <p class="text-zinc-400 text-xl max-w-3xl">
            {{ __('messages.barbers.description') }}
        </p>

    </div>

    @if (strtolower(session('role')) === 'gerente')
        <div class="flex justify-end mb-8">
            <a href="{{ route('empleados.index') }}"
                class="inline-block rounded-xl bg-amber-500 px-6 py-3 text-zinc-900 font-semibold hover:bg-amber-400 transition">
                Gestión de empleados
            </a>
        </div>
    @endif

    @if ($barberos->isEmpty())

        <div class="text-center text-zinc-400 text-xl py-20">
            {{ __('messages.barbers.no_barbers') }}
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10">

            @foreach ($barberos as $barbero)
                <div
                    class="bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-800 shadow-xl hover:border-amber-500 hover:shadow-amber-500/20 transition-all duration-300 group">

                    <div class="h-[430px] overflow-hidden">

                        @php
                            $imagen = $barbero->imagen_emp;

                            if (!empty($imagen)) {
                                $imagen = str_replace('\\', '/', $imagen);
                            } else {
                                $imagen = 'img/Empleados/Default.jpg';
                            }
                        @endphp

                        <img src="{{ url($imagen) }}" alt="{{ $barbero->nombre }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                            onerror="this.onerror=null;this.src='{{ url('img/Empleados/Default.jpg') }}';">
                    </div>

                    <div class="p-8">

                        <h3 class="text-4xl font-bold text-white">

                            {{ $barbero->nombre }}
                            {{ $barbero->apellido_p }}
                            {{ $barbero->apellido_m }}

                        </h3>

                        <p class="uppercase tracking-[5px] text-amber-500 mt-2">
                            {{ $barbero->rol }}
                        </p>

                        @if (!empty($barbero->especialidad))
                            <div class="mt-6">

                                <h4 class="text-white font-semibold">
                                    {{ __('messages.barbers.specialty') }}
                                </h4>

                                <p class="text-zinc-400 mt-2">
                                    {{ $barbero->especialidad }}
                                </p>

                            </div>
                        @endif

                        @if (!empty($barbero->telefono))
                            <div class="mt-4">

                                <h4 class="text-white font-semibold">
                                    {{ __('messages.barbers.phone') }}
                                </h4>

                                <p class="text-zinc-400">
                                    {{ $barbero->telefono }}
                                </p>

                            </div>
                        @endif

                        @if (!empty($barbero->correo))
                            <div class="mt-4">

                                <h4 class="text-white font-semibold">
                                    {{ __('messages.barbers.email') }}
                                </h4>

                                <p class="text-zinc-400 break-all">
                                    {{ $barbero->correo->correo ?? 'Sin correo' }}
                                </p>

                            </div>
                        @endif

                        <div class="flex gap-1 text-amber-400 text-2xl mt-6">
                            ★ ★ ★ ★ ★
                        </div>

                        @if (session('role'))
                            <div class="mt-8">

                                <a href="{{ url('/citas') }}?barbero={{ urlencode($barbero->nombre . ' ' . $barbero->apellido_p . ' ' . $barbero->apellido_m) }}"
                                    class="block w-full text-center bg-amber-500 hover:bg-amber-600 text-black font-bold py-4 rounded-xl transition">

                                    {{ __('messages.barbers.book_appointment') }}

                                </a>

                            </div>
                        @endif

                    </div>

                </div>
            @endforeach

        </div>

    @endif

@endsection
