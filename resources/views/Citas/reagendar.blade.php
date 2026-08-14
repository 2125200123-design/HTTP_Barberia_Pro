@extends('Plantilla.plantilla')

@section('title', 'Reagendar cita')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-8">

        <h2 class="text-4xl font-bold text-amber-400 mb-2">Reagendar cita</h2>
        <p class="text-zinc-400 mb-8">Cambia la fecha, hora o barbero de tu cita.</p>

        <form action="{{ route('citas.reagendar') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="cita_id" value="{{ $cita->cita_id }}">

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-zinc-300">Fecha</label>
                    <input type="date" name="fecha" value="{{ \Carbon\Carbon::parse($cita->fecha)->format('Y-m-d') }}"
                           class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">
                </div>

                <div>
                    <label class="block mb-2 text-zinc-300">Hora</label>
                    <input type="hidden" name="hora" id="horaSeleccionada" value="{{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}">
                    <div id="contenedorHorarios" class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <p class="text-zinc-500 col-span-full">Selecciona un barbero y una fecha.</p>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-2 text-zinc-300">Barbero</label>
                    <input type="text" name="barbero" value="{{ $cita->barbero }}"
                           class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none">
                </div>
            </div>

            <div class="flex justify-between mt-8">
                <a href="{{ url('/mis-citas') }}" class="inline-block rounded-xl bg-red-600 px-6 py-3 text-white font-semibold hover:bg-red-500 transition">Cancelar</a>
                <button type="submit" class="inline-block rounded-xl bg-amber-500 px-6 py-3 text-zinc-900 font-semibold hover:bg-amber-400 transition">Guardar cambios</button>
            </div>
        </form>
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