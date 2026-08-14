@extends('Plantilla.plantilla')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-10">

        @if(session('success'))
            <div id="popup-alert" class="fixed top-6 right-6 z-50 hidden max-w-xl rounded-3xl border border-amber-500 bg-amber-300 text-black shadow-xl p-5 transition duration-300">
                <div class="flex items-start gap-4">
                    <div class="mt-1 inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-black text-amber-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.24 19.13a9 9 0 1113.52 0L12 4.5 5.24 19.13z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-base font-semibold">ATENCIÓN</p>
                        <p class="mt-1 text-sm leading-6">Listo Amigo Kranreo, ya quedo agendada tu cita y se te envio un correo y un whatsapp con la confirmacion. {{ session('success') }}</p>
                    </div>
                    <button type="button" onclick="document.getElementById('popup-alert').style.display='none'" class="text-black hover:text-zinc-800">
                        &times;
                    </button>
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var alertBox = document.getElementById('popup-alert');
                    if (alertBox) {
                        alertBox.classList.remove('hidden');
                        setTimeout(function () {
                            alertBox.style.opacity = '0';
                        }, 7000);
                    }
                });
            </script>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-3xl border border-zinc-800 bg-black/40 p-4 text-white">
                <p class="text-red-300">{{ session('error') }}</p>
            </div>
        @endif

        @if(session('cita_confirmacion'))
            <div class="mb-6 rounded-3xl border border-amber-400 bg-amber-300 text-black p-6">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-bold">{{ __('messages.appointments.change') }}</h3>
                        <p class="mt-1 text-sm text-zinc-900">{{ __('messages.appointments.appointment_confirmed') }}</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-black px-3 py-1 text-sm font-semibold text-amber-300">{{ __('messages.appointments.booking_data') }}</span>
                </div>

                <div class="grid sm:grid-cols-2 gap-4 mt-6 text-sm text-zinc-900">
                    <div><span class="font-semibold">{{ __('messages.appointments.date_label') }}:</span> {{ session('cita_confirmacion.fecha') }}</div>
                    <div><span class="font-semibold">{{ __('messages.appointments.time_label') }}:</span> {{ session('cita_confirmacion.hora') }}</div>
                    <div><span class="font-semibold">{{ __('messages.appointments.client') }}:</span> {{ session('cita_confirmacion.cliente') }}</div>
                    <div><span class="font-semibold">{{ __('messages.appointments.id') ?? 'ID' }}:</span> {{ session('cita_confirmacion.id') }}</div>

                    <button id="reagendar-cita" type="button" class="btn btn-primary hover:bg-amber-400">{{ __('messages.appointments.change') }}</button>
                </div>

                <div id="cancel-details" class="hidden mt-6 rounded-3xl border border-zinc-800 bg-zinc-900 p-6">
                    <p class="text-zinc-300 mb-4">{{ __('messages.appointments.cancel_appointment_description') }}</p>
                    <form action="/cancelar-cita" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="cliente" value="{{ session('cita_confirmacion.cliente') }}">
                        <input type="hidden" name="fecha" value="{{ session('cita_confirmacion.fecha') }}">
                        <input type="hidden" name="cita_id" value="{{ session('cita_confirmacion.id') }}">
                        <div>
                            <textarea name="motivo" rows="4" required class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none" placeholder="{{ __('messages.appointments.cancel_reason') }}"></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-danger hover:bg-red-500">{{ __('messages.appointments.send_cancel_request') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <form action="/citas/agendar" method="POST">
            @csrf

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-4xl font-bold text-amber-400 mb-2">{{ __('messages.appointments.appointment_booking_title') }}</h2>
                    <p class="text-zinc-400">{{ __('messages.appointments.appointment_booking_description') }}</p>
                </div>
            </div>

<div class="grid md:grid-cols-2 gap-6">

    <div>
        <label class="block mb-2 text-zinc-300 ">
            {{ __('messages.appointments.name_surname') }}
        </label>

        @if(session('email') && isset($cliente))

            <input
                type="text"
                class="w-full bg-zinc-700 border border-zinc-600 rounded-xl px-4 py-3 text-white"
                value="{{ $cliente->nombre }} {{ $cliente->apellido_p }} {{ $cliente->apellido_m }}"
                readonly>

            <input
                type="hidden"
                name="cliente"
                value="{{ $cliente->nombre }} {{ $cliente->apellido_p }} {{ $cliente->apellido_m }}">

        @else

            <input
                type="text"
                name="cliente"
                value="{{ old('cliente') }}"
                class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                placeholder="{{ __('messages.appointments.name_surname') }}">

        @endif
    </div>

                <div>
                    <label class="block mb-2 text-zinc-300">{{ __('messages.appointments.phone') }}</label>
                    <input type="text" name="telefono"
                        value="{{ old('telefono', optional($cliente)->telefono) }}"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.appointments.phone') }}">
                </div>

                <div>
                    <label class="block mb-2 text-zinc-300">{{ __('messages.appointments.date_label') }}</label>
                    <input type="date" name="fecha" min="{{ date('Y-m-d') }}"
                        value="{{ old('fecha') }}"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">
                </div>

                <div>
                    <label class="block mb-2 text-zinc-300">
                        {{ __('messages.appointments.time_label') }}
                    </label>

                    <input
                        type="hidden"
                        name="hora"
                        id="horaSeleccionada"
                        value="{{ old('hora') }}">

                    <div
                        id="contenedorHorarios"
                        class="grid grid-cols-2 md:grid-cols-4 gap-3">

                        <p class="text-zinc-500 col-span-full">
                            Selecciona un barbero y una fecha.
                        </p>

                    </div>
                </div>
            </div>

                <div>
                    <label class="block mb-2 text-zinc-300">
                        {{ __('messages.appointments.barber') }}
                    </label>

                    @if(request()->has('barbero'))

                        <input
                            type="text"
                            class="w-full bg-zinc-700 border border-zinc-600 rounded-xl px-4 py-3 text-white"
                            value="{{ request('barbero') }}"
                            readonly>

                        <input
                            type="hidden"
                            name="barbero"
                            value="{{ request('barbero') }}">

                    @else

                        @php
                            $barberos = \App\Models\Empleado::where('rol', 'Barbero')->get();
                        @endphp

                        <select
                            name="barbero"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">

                            <option value="">
                                {{ __('messages.appointments.select_barber') }}
                            </option>

                            @foreach($barberos as $barbero)

                                <option
                                    value="{{ $barbero->nombre }} {{ $barbero->apellido_p }} {{ $barbero->apellido_m }}"
                                    {{ old('barbero') == $barbero->nombre.' '.$barbero->apellido_p.' '.$barbero->apellido_m ? 'selected' : '' }}>

                                    {{ $barbero->nombre }}
                                    {{ $barbero->apellido_p }}
                                    {{ $barbero->apellido_m }}

                                </option>

                            @endforeach

                        </select>

                    @endif

                </div>

            <div class="mt-6">
                <label class="block mb-2 text-zinc-300">{{ __('messages.appointments.observations') }}</label>
                <textarea name="observaciones" rows="4"
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white resize-none focus:border-amber-400 focus:outline-none"
                    placeholder="{{ __('messages.appointments.observations') }}">{{ old('observaciones') }}</textarea>
            </div>

            <div class="flex justify-end gap-4 mt-10">
                <button type="reset"
                    class="px-8 py-3 rounded-xl border border-zinc-700 text-zinc-300 hover:bg-zinc-800 transition">{{ __('messages.appointments.clear') }}</button>

                <button type="submit" class="btn btn-primary hover:bg-amber-400">{{ __('messages.appointments.book_appointment') }}</button>
            </div>
        </form>

        @if(session('cita_confirmacion'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var cancelButton = document.getElementById('toggle-cancel-section');
                    var cancelDetails = document.getElementById('cancel-details');
                    var rescheduleButton = document.getElementById('reagendar-cita');
                    var bookingForm = document.querySelector('form[action="/citas/agendar"]');

                    if (cancelButton && cancelDetails) {
                        cancelButton.addEventListener('click', function () {
                            cancelDetails.classList.toggle('hidden');
                            if (!cancelDetails.classList.contains('hidden')) {
                                cancelDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        });
                    }

                    if (rescheduleButton && bookingForm) {
                        rescheduleButton.addEventListener('click', function () {
                            bookingForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            var firstInput = bookingForm.querySelector('input, select, textarea');
                            if (firstInput) {
                                firstInput.focus();
                            }
                        });
                    }
                });
            </script>
        @endif
    </div>

</div>

<script>

const horarios = [
    "09:00",
    "10:00",
    "11:00",
    "12:00",
    "13:00",
    "14:00",
    "15:00",
    "16:00",
    "17:00",
    "18:00"
];

const fechaInput = document.querySelector('input[name="fecha"]');
const barberoInput = document.getElementsByName("barbero")[0];
const contenedor = document.getElementById('contenedorHorarios');
const horaHidden = document.getElementById('horaSeleccionada');

async function cargarHorarios(){

    if(!fechaInput.value || !barberoInput.value){
        return;
    }

    const respuesta = await fetch(
        `/horarios-disponibles?barbero=${encodeURIComponent(barberoInput.value)}&fecha=${fechaInput.value}`
    );

    const ocupados = await respuesta.json();

    contenedor.innerHTML="";

    horarios.forEach(hora=>{

        let pasado = false;

        const hoy = new Date();
        const fechaSeleccionada = new Date(fechaInput.value + "T" + hora);

        if(fechaSeleccionada < hoy){
            pasado = true;
        }

        const boton=document.createElement("button");

        boton.type="button";

        boton.innerHTML=hora;

        boton.className="rounded-xl py-3 border transition";

        if(ocupados.includes(hora) || pasado){

            boton.disabled=true;

                boton.classList.add(
                    "bg-red-700",
                    "border-red-700",
                    "text-white",
                    "cursor-not-allowed"
                );

                if(pasado){
                    boton.innerHTML = hora + " ⏰";
                }else{
                    boton.innerHTML = hora + " ❌";
                }

        }else{

            boton.classList.add(
                "bg-zinc-800",
                "border-zinc-700",
                "text-white",
                "hover:bg-amber-500",
                "hover:text-black"
            );

            boton.onclick=function(){

                horaHidden.value=hora;

                document.querySelectorAll("#contenedorHorarios button")
                    .forEach(b=>{

                        if(!b.disabled){

                            b.classList.remove(
                                "bg-amber-500",
                                "text-black"
                            );

                            b.classList.add(
                                "bg-zinc-800",
                                "text-white"
                            );

                        }

                    });

                boton.classList.remove(
                    "bg-zinc-800",
                    "text-white"
                );

                boton.classList.add(
                    "bg-amber-500",
                    "text-black"
                );

            }

        }

        contenedor.appendChild(boton);

    });

}

fechaInput.addEventListener("change", cargarHorarios);

if(barberoInput.tagName === "SELECT"){
    barberoInput.addEventListener("change", cargarHorarios);
}

document.addEventListener("DOMContentLoaded",()=>{

    setTimeout(()=>{

        if(fechaInput.value && barberoInput.value){

            cargarHorarios();

        }

    },300);

});

</script>

@endsection