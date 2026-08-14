@extends('Plantilla.plantilla')

@section('title', __('messages.employees.edit_title'))

@section('content')

<div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-8">

    <h2 class="text-4xl font-bold text-amber-400 mb-6">
        {{ __('messages.employees.edit_title') }}
    </h2>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-600/40 bg-red-500/10 px-4 py-3 text-red-300">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('empleados.update', $empleado->empleado_id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.name') }}</label>
                <input type="text" name="nombre" value="{{ old('nombre', $empleado->nombre) }}"
                       required class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
            </div>

            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.paternal_surname') }}</label>
                <input type="text" name="apellido_p" value="{{ old('apellido_p', $empleado->apellido_p) }}"
                       required class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
            </div>

            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.maternal_surname') }}</label>
                <input type="text" name="apellido_m" value="{{ old('apellido_m', $empleado->apellido_m) }}"
                       required class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
            </div>

            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.phone') }}</label>
                <input type="text" name="telefono" value="{{ old('telefono', $empleado->telefono) }}"
                       required class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
            </div>

            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.rfc') }}</label>
                <input type="text" name="rfc" value="{{ old('rfc', $empleado->rfc) }}"
                       required class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
            </div>

            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.address') }}</label>
                <input type="text" name="domicilio" value="{{ old('domicilio', $empleado->domicilio) }}"
                       required class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
            </div>

            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.email') }}</label>
                <input type="email" name="correo" value="{{ old('correo', $empleado->correo->correo ?? '') }}"
                       required class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
            </div>

            <div>
                <label class="block text-zinc-300 mb-2">{{ __('messages.employees.role') }}</label>
                <select name="rol" required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
                    <option value="Administrador" {{ $empleado->rol === 'Administrador' ? 'selected' : '' }}>{{ __('messages.employees.administrator') }}</option>
                    <option value="Gerente" {{ $empleado->rol === 'Gerente' ? 'selected' : '' }}>{{ __('messages.employees.manager') }}</option>
                    <option value="Barbero" {{ $empleado->rol === 'Barbero' ? 'selected' : '' }}>{{ __('messages.employees.barber') }}</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-zinc-300 mb-2">{{ __('messages.employees.current_image') }}</label>
            @php
                $imagen = $empleado->imagen_emp;
                if(!empty($imagen)){
                    $imagen = str_replace('\\','/',$imagen);
                } else {
                    $imagen = 'img/Empleados/Default.jpg';
                }
            @endphp
            <img src="{{ url($imagen) }}" alt="{{ $empleado->nombre }}"
                 class="w-32 h-32 object-cover rounded-xl mb-4"
                 onerror="this.onerror=null;this.src='{{ url('img/Empleados/Default.jpg') }}';">

            <label class="block text-zinc-300 mb-2">{{ __('messages.employees.change_image') }}</label>
            <input type="file" name="imagen_emp" accept="image/*"
                   class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('empleados.index') }}"
               class="px-6 py-3 rounded-xl bg-zinc-700 text-white hover:bg-zinc-600 transition">
                {{ __('messages.employees.cancel') }}
            </a>
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-amber-500 text-zinc-900 font-semibold hover:bg-amber-400 transition">
                {{ __('messages.employees.save_changes') }}
            </button>
        </div>
    </form>
</div>

@endsection