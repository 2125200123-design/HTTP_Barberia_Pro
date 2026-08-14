@extends('Plantilla.plantilla')

@section('title', 'Administración')

@section('content')

@if(session('role') === 'gerente')

<div class="max-w-6xl mx-auto">

    <div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-8">

        <div class="mb-8">

        <h2 class="text-4xl font-bold text-amber-400">
            {{ __('messages.employees.register') }}
        </h2>

        <p class="text-zinc-400 mt-2">
            {{ __('messages.employees.register_description') }}
        </p>

        </div>


        @if(session('success'))

            <div class="mb-6 rounded-xl border border-emerald-600/40 bg-emerald-500/10 px-4 py-3 text-emerald-300">
                {{ session('success') }}
            </div>

        @endif


        @if($errors->any())

            <div class="mb-6 rounded-xl border border-red-600/40 bg-red-500/10 px-4 py-3 text-red-300">

                <ul class="list-disc list-inside">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif



<form action="{{ route('admin.storeEmpleado') }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-6">

    @csrf


    <div class="grid md:grid-cols-2 gap-6">


        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.name') }}
            </label>

            <input
                type="text"
                name="nombre"
                value="{{ old('nombre') }}"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.paternal_surname') }}
            </label>

            <input
                type="text"
                name="apellido_p"
                value="{{ old('apellido_p') }}"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.maternal_surname') }}
            </label>

            <input
                type="text"
                name="apellido_m"
                value="{{ old('apellido_m') }}"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.phone') }}
            </label>

            <input
                type="text"
                name="telefono"
                value="{{ old('telefono') }}"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.rfc') }}
            </label>

            <input
                type="text"
                name="rfc"
                value="{{ old('rfc') }}"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.address') }}
            </label>

            <input
                type="text"
                name="domicilio"
                value="{{ old('domicilio') }}"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.email') }}
            </label>

            <input
                type="email"
                name="correo"
                value="{{ old('correo') }}"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.position') }}
            </label>

            <select
                name="rol"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

                <option value="">
                    {{ __('messages.employees.select_role') }}
                </option>

                <option value="Administrador">
                    {{ __('messages.employees.administrator') }}
                </option>

                <option value="Gerente">
                    {{ __('messages.employees.manager') }}
                </option>

                <option value="Barbero">
                    {{ __('messages.employees.barber') }}
                </option>

            </select>

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.password') }}
            </label>

            <input
                type="password"
                name="contrasena"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>



        <div>

            <label class="block text-zinc-300 mb-2">
                {{ __('messages.employees.confirm_password') }}
            </label>

            <input
                type="password"
                name="contrasena_confirmation"
                required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

        </div>


    </div>



    <div>

        <label class="block text-zinc-300 mb-2">
            {{ __('messages.employees.employee_image') }}
        </label>


        <input
            type="file"
            name="imagen_emp"
            accept="image/*"
            class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-white">

    </div>




    <div class="flex justify-end">

        <button
            type="submit"
            class="btn btn-primary hover:bg-amber-400">

            {{ __('messages.employees.register_button') }}

        </button>

    </div>


</form>


</div>


@else


<div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-8 text-center">

<h2 class="text-3xl font-bold text-red-400">
    {{ __('messages.employees.restricted_access') }}
</h2>

<p class="text-zinc-400 mt-4">
    {{ __('messages.employees.restricted_message') }}
</p>

</div>
@endif
@endsection