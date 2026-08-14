@extends('Plantilla.plantilla')

@section('title', __('messages.employees.title'))

@section('content')

<div class="mb-12 flex justify-between items-center">
    <h2 class="text-5xl font-bold text-white">
        {{ __('messages.employees.list_title') }}
    </h2>

    @if(session('role') === 'Gerente')
        <a href="{{ route('admin.storeEmpleado') }}"
           class="rounded-xl bg-amber-500 px-6 py-3 text-zinc-900 font-semibold hover:bg-amber-400 transition">
            {{ __('messages.employees.register_new') }}
        </a>
    @endif
</div>

@if($empleados->isEmpty())
    <div class="text-center text-zinc-400 text-xl py-20">
        {{ __('messages.employees.no_employees') }}
    </div>
@else
    <div class="overflow-x-auto">
        <table class="w-full border border-zinc-800 rounded-2xl overflow-hidden">
            <thead class="bg-zinc-900 text-amber-400">
                <tr>
                    <th class="px-6 py-4 text-left">
                        {{ __('messages.employees.image') }}
                    </th>
                    <th class="px-6 py-4 text-left">
                        {{ __('messages.employees.name') }}
                    </th>
                    <th class="px-6 py-4 text-left">
                        {{ __('messages.employees.role') }}
                    </th>
                    <th class="px-6 py-4 text-left">
                        {{ __('messages.employees.email') }}
                    </th>
                    <th class="px-6 py-4 text-left">
                        {{ __('messages.employees.actions') }}
                    </th>
                </tr>
            </thead>

            <tbody class="bg-zinc-800 text-white">
                @foreach($empleados as $empleado)
                    @php
                        $imagen = $empleado->imagen_emp;
                        if(!empty($imagen)){
                            $imagen = str_replace('\\','/',$imagen);
                        } else {
                            $imagen = 'img/Empleados/Default.jpg';
                        }
                    @endphp

                    <tr class="border-t border-zinc-700 hover:bg-zinc-700/50 transition">
                        <td class="px-6 py-4">
                            <img src="{{ url($imagen) }}"
                                 alt="{{ $empleado->nombre }}"
                                 class="w-16 h-16 object-cover rounded-xl"
                                 onerror="this.onerror=null;this.src='{{ url('img/Empleados/Default.jpg') }}';">
                        </td>

                        <td class="px-6 py-4">
                            {{ $empleado->nombre }} 
                            {{ $empleado->apellido_p }} 
                            {{ $empleado->apellido_m }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $empleado->rol }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $empleado->correo->correo ?? __('messages.employees.no_email') }}
                        </td>

                        <td class="px-6 py-4 flex gap-2">
                            <a href="{{ route('empleados.update', $empleado->empleado_id) }}"
                               class="px-4 py-2 bg-blue-500 hover:bg-blue-600 rounded-lg text-white font-semibold">
                                {{ __('messages.employees.edit') }}
                            </a>

                            <form action="{{ route('empleados.destroy', $empleado->empleado_id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-4 py-2 bg-red-500 hover:bg-red-600 rounded-lg text-white font-semibold"
                                        onclick="return confirm('{{ __('messages.employees.delete_confirm') }}')">
                                    {{ __('messages.employees.delete') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection