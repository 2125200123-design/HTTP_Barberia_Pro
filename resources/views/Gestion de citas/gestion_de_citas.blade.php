@extends('Plantilla.plantilla')

@section('title', __('messages.appointments.title'))

@section('content')
    <h2 class="text-3xl font-bold text-amber-400 mb-6">{{ __('messages.appointments.title') }}</h2>

    <div class="bg-zinc-900 rounded-3xl border border-zinc-800 p-6 mb-10">
        <h3 class="text-xl font-bold text-white mb-4">{{ __('messages.appointments.calendar') }}</h3>
        <div id="calendar"></div>
    </div>

    @if(isset($isUsuario) && $isUsuario)
        <div class="rounded-3xl border border-zinc-800 p-6 text-zinc-400 mb-6">
            <p>{{ __('messages.appointments.read_only') }}</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($citas as $cita)
                <div class="bg-zinc-900 rounded-3xl border border-zinc-800 hover:border-amber-500 transition p-5">
                    <h3 class="text-2xl font-bold text-white">{{ $cita->cliente->nombre ?? __('messages.appointments.client') }} {{ $cita->cliente->apellido_p ?? '' }}</h3>
                    <p class="text-zinc-400 mt-3">{{ __('messages.appointments.service') }}: {{ $cita->barbero }}</p>
                    <p class="text-zinc-400">{{ __('messages.appointments.date_label') }}: {{ $cita->fecha }} {{ $cita->hora }}</p>
                    <p class="text-zinc-400">{{ __('messages.appointments.id') }}: {{ $cita->cita_id }}</p>
                    <p class="text-amber-400 font-semibold">{{ __('messages.appointments.status_label') }}: {{ $cita->estado }}</p>
                    <div class="mt-4 flex gap-2">
                        <button onclick="openModal('{{ $cita->cliente->nombre ?? '' }} {{ $cita->cliente->apellido_p ?? '' }}','{{ $cita->barbero }}','{{ $cita->fecha }}T{{ $cita->hora }}','{{ $cita->estado }}')"
                            class="btn btn-secondary hover:bg-blue-600">{{ __('messages.appointments.edit') }}</button>
                        <button class="btn btn-danger hover:bg-red-600">{{ __('messages.appointments.canceled') }}</button>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-zinc-900 rounded-3xl border border-zinc-800 p-6 text-zinc-400">
                    {{ __('messages.appointments.no_appointments') }}
                </div>
            @endforelse
        </div>

        <div id="editModal" class="fixed inset-0 bg-black/70 flex items-center justify-center hidden">
            <div class="bg-zinc-900 rounded-3xl border border-zinc-700 p-8 w-[400px]">
                <h3 class="text-xl font-bold text-white mb-4">{{ __('messages.appointments.edit') }}</h3>

                <form>
                    <label class="block text-zinc-400 mb-2">{{ __('messages.appointments.client') }}</label>
                    <input id="clienteInput" type="text" class="w-full px-4 py-2 rounded bg-zinc-800 text-white mb-4">

                    <label class="block text-zinc-400 mb-2">{{ __('messages.appointments.service_label') }}</label>
                    <input id="servicioInput" type="text" class="w-full px-4 py-2 rounded bg-zinc-800 text-white mb-4">

                    <label class="block text-zinc-400 mb-2">{{ __('messages.appointments.date_label') }}</label>
                    <input id="fechaInput" type="datetime-local" class="w-full px-4 py-2 rounded bg-zinc-800 text-white mb-4">

                    <label class="block text-zinc-400 mb-2">{{ __('messages.appointments.status_label') }}</label>
                    <select id="estadoInput" class="w-full px-4 py-2 rounded bg-zinc-800 text-white mb-6">
                        <option>{{ __('messages.appointments.confirmed') }}</option>
                        <option>{{ __('messages.appointments.pending') }}</option>
                        <option>{{ __('messages.appointments.Cancel') }}</option>
                    </select>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="closeModal()" class="btn btn-danger hover:bg-red-600">{{ __('messages.common.cancel') }}</button>
                        <button type="submit" class="btn btn-primary hover:bg-amber-600">{{ __('messages.common.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: [
                    { title: 'Cita con Juan Pérez', start: '2026-07-10T15:00:00', color: '#22c55e' },
                    { title: 'Cita pendiente con María', start: '2026-07-12T11:00:00', color: '#facc15' }
                ]
            });
            calendar.render();
        });

        function openModal(cliente, servicio, fecha, estado) {
            document.getElementById('clienteInput').value = cliente;
            document.getElementById('servicioInput').value = servicio;
            document.getElementById('fechaInput').value = fecha;
            document.getElementById('estadoInput').value = estado;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
@endpush

