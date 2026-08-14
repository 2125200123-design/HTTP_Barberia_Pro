
@extends('Plantilla.plantilla')

@section('title', __('messages.appointments.my_appointments'))

@section('content')

<div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-10">

    <h2 class="text-5xl font-bold text-white mb-4">
        {{ __('messages.appointments.my_appointments') }}
    </h2>

    <p class="text-zinc-400 text-xl mb-10">
        {{ __('messages.appointments.my_appointments_description') }}
    </p>

    @if(session('success'))

    @endif

    @if(session('error'))

    @endif

    @if($citas->isEmpty())

        <h3 class="text-3xl text-white font-bold">
            No tienes citas registradas.
        </h3>

        <p class="text-zinc-400 mt-4">
            {{ __('messages.appointments.book_first_appointment') }}
        </p>

        <a href="{{ url('/citas') }}"
           class="inline-block mt-8 bg-amber-500 hover:bg-amber-600 text-black font-bold px-8 py-3 rounded-xl">

            Agendar cita

        </a>

    @else

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">

            @foreach($citas as $cita)

                <div class="bg-black/40 border border-zinc-800 rounded-3xl p-8">

                    <div class="flex justify-between items-center mb-6">

                        <h3 class="text-3xl text-white font-bold">
                            {{ __('messages.appointments.appointment_number') }} #{{ $cita->cita_id }}
                        </h3>

                        @if($cita->estado == 'Pendiente')

                            <span class="bg-yellow-500/20 text-yellow-400 px-4 py-2 rounded-full font-semibold">
                                Pendiente
                            </span>

                        @elseif($cita->estado == 'Confirmada')

                            <span class="bg-green-500/20 text-green-400 px-4 py-2 rounded-full font-semibold">
                                Confirmada
                            </span>

                        @elseif($cita->estado == 'Cancelada')

                            <span class="bg-red-500/20 text-red-400 px-4 py-2 rounded-full font-semibold">
                                {{ __('messages.appointments.cancelled') }}
                            </span>

                        @else

                            <span class="bg-blue-500/20 text-blue-400 px-4 py-2 rounded-full font-semibold">
                                {{ $cita->estado }}
                            </span>

                        @endif

                    </div>

                    <div class="space-y-5">

                        <div>
                            <p class="text-zinc-500 uppercase text-sm">
                                {{ __('messages.appointments.barber') }}
                            </p>

                            <p class="text-white text-xl">
                                {{ $cita->barbero }}
                            </p>
                        </div>

                        <div>
                            <p class="text-zinc-500 uppercase text-sm">
                                {{ __('messages.appointments.date_label') }}
                            </p>

                            <p class="text-white text-xl">
                                {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-zinc-500 uppercase text-sm">
                                {{ __('messages.appointments.time_label') }}
                            </p>

                            <p class="text-white text-xl">
                                {{ substr($cita->hora,0,5) }}
                            </p>
                        </div>

                        @if(!empty($cita->observaciones))

                            <div>
                                <p class="text-zinc-500 uppercase text-sm">
                                    {{ __('messages.appointments.observations') }}
                                </p>

                                <p class="text-white">
                                    {{ $cita->observaciones }}
                                </p>
                            </div>

                        @endif

                    </div>

                    @if($cita->estado != 'Cancelada' && $cita->estado != 'Finalizada')

                        <div class="flex gap-4 mt-8">

                            <a href="{{ route('citas.reagendar.form', $cita->cita_id) }}"
                               class="flex-1 text-center bg-amber-500 hover:bg-amber-600 text-black font-bold py-3 rounded-xl">

                                {{ __('messages.appointments.reschedule') }}

                            </a>

                            <form action="{{ route('citas.cancelar', $cita->cita_id) }}"
                                  method="POST"
                                  class="flex-1"
                                  onsubmit="return confirm('{{ __('messages.appointments.cancel_confirmation') }}')">

                                @csrf

                                <button
                                    type="submit"
                                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl">

                                    {{ __('messages.appointments.cancelled') }}

                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection

