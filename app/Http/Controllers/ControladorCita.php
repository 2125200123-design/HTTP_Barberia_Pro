<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Cliente;
use App\Mail\ConfirmacionCita;
use App\Mail\CancelacionCita;
use App\Mail\ReagendarCita;

use Carbon\Carbon;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ControladorCita extends Controller
{
    public function agendar(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string|max:100',
            'telefono' => 'required|string|max:15',
            'fecha' => 'required|date',
            'hora' => 'required',
            'barbero' => 'required|string|max:50',
            'observaciones' => 'nullable|string|max:500',
        ]);

        $fechaHora = Carbon::parse(
            $request->fecha.' '.$request->hora
        );

        if($fechaHora->isPast()){

            return back()->with(
                'error',
                'No puedes agendar una cita en un horario que ya pasó.'
            );

        }

        if (session('role') && ! in_array(session('role'), ['cliente', 'usuario', 'administrador', 'gerente'], true)) {
            return redirect('/inicio');
        }

        $clienteNombre = $request->input('cliente');
        $telefono = $request->input('telefono');
        $fecha = $request->input('fecha');
        $hora = $request->input('hora');
        $barbero = $request->input('barbero');
        $observaciones = $request->input('observaciones');

        $cliente = null;

        if (session('email')) {
            $cliente = Cliente::where('correo', session('email'))->first();
        }

        if (! $cliente) {
            $nombreParts = preg_split('/\s+/', trim($clienteNombre));
            $nombre = $nombreParts[0] ?? '-';
            $apellido_p = $nombreParts[1] ?? '-';
            $apellido_m = count($nombreParts) > 2 ? implode(' ', array_slice($nombreParts, 2)) : '-';

            $cliente = Cliente::create([
                'nombre' => $nombre,
                'apellido_p' => $apellido_p,
                'apellido_m' => $apellido_m,
                'correo' => 'guest_' . uniqid() . '@2ks.local',
                'contrasena' => Hash::make(bin2hex(random_bytes(8))),
                'telefono' => $telefono,
            ]);
        }

        $horaSeleccionada = Carbon::createFromFormat('H:i', $hora);
        $horaInicio = $horaSeleccionada->copy()->subMinutes(59);
        $horaFin = $horaSeleccionada->copy()->addMinutes(59);

        $existeCita = Cita::where('barbero', $barbero)
            ->where('fecha', $fecha)
            ->where('estado', '!=', 'Cancelada')
            ->whereBetween('hora', [
                $horaInicio->format('H:i:s'),
                $horaFin->format('H:i:s')
            ])
            ->exists();

        if ($existeCita) {
            return back()
                ->withInput()
                ->with('error', 'Ese barbero ya tiene una cita dentro de ese horario. Selecciona otra hora o elige otro barbero.');
        }

        $cita = Cita::create([
            'fecha' => $fecha,
            'hora' => $hora,
            'estado' => 'Pendiente',
            'cliente_id' => $cliente->cliente_id,
            'barbero' => $barbero,
            'observaciones' => $observaciones,
        ]);

        if (!empty($cliente->correo) && !str_starts_with($cliente->correo, 'guest_')) {

            Mail::to($cliente->correo)->send(
                new ConfirmacionCita(
                    $cliente->nombre . ' ' . $cliente->apellido_p,
                    $barbero,
                    $fecha,
                    $hora,
                    $cita->cita_id
                )
            );

        }

        return redirect('/citas')
            ->with('success', 'Cita agendada con éxito. Tu número de cita es ' . $cita->cita_id . '.')
            ->with('cita_confirmacion', [
                'fecha' => $fecha,
                'hora' => $hora,
                'cliente' => $clienteNombre,
                'id' => $cita->cita_id,
                'barbero' => $barbero,
            ]);
    }

    public function cancel(Request $request, $cita)
    {
        if (!session('role')) {
            return redirect('/login');
        }

        $cita = Cita::find($cita);

        if (!$cita) {
            return redirect('/citas')
                ->with('error', 'La cita no existe.');
        }

        if ($cita->estado === 'Cancelada') {
            return redirect('/citas')
                ->with('error', 'La cita ya fue cancelada.');
        }

        $cita->estado = 'Cancelada';
        $cita->save();

        $cliente = Cliente::find($cita->cliente_id);

            if ($cliente && !empty($cliente->correo) && !str_starts_with($cliente->correo, 'guest_')) {

                Mail::to($cliente->correo)->send(
                    new CancelacionCita(
                        $cliente->nombre . ' ' . $cliente->apellido_p,
                        $cita->barbero,
                        $cita->fecha,
                        substr($cita->hora, 0, 5),
                        $cita->cita_id
                    )
                );

            }

            return redirect('/citas')
                ->with('success', 'La cita #' . $cita->cita_id . ' fue cancelada correctamente.');
        }

    public function misCitas()
    {
        if (!session('email')) {
            return redirect('/login');
        }

        $cliente = Cliente::where('correo', session('email'))->first();

        if (!$cliente) {
            return redirect('/login');
        }

        $citas = Cita::where('cliente_id', $cliente->cliente_id)
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('Citas.mis-citas', compact('citas'));
    }

    public function horariosDisponibles(Request $request)
    {
        $ocupados = Cita::where('barbero', $request->barbero)
            ->where('fecha', $request->fecha)
            ->whereIn('estado', [
                'Pendiente',
                'Confirmada'
            ])
            ->pluck('hora')
            ->map(function($hora){
                return substr($hora,0,5);
            });

        return response()->json($ocupados);
    }
    public function formReagendar($id)
    {
        $cita = Cita::find($id);

        if(!$cita){
            return redirect('/mis-citas')
                ->with('error','La cita no existe.');
        }

        if($cita->estado === 'Cancelada'){
            return redirect('/mis-citas')
                ->with('error','No puedes reagendar una cita cancelada.');
        }

        return view('Citas.reagendar', compact('cita'));
    }
    public function reagendar(Request $request)
{
    $request->validate([
        'cita_id' => 'required|exists:citas,cita_id',
        'fecha'   => 'required|date',
        'hora'    => 'required',
        'barbero' => 'required|string|max:100',
    ]);

    $fechaHora = Carbon::parse($request->fecha . ' ' . $request->hora);

    if ($fechaHora->isPast()) {
        return back()->with('error', 'No puedes reagendar a un horario que ya pasó.');
    }

    $ocupada = Cita::where('barbero', $request->barbero)
        ->where('fecha', $request->fecha)
        ->where('hora', $request->hora)
        ->where('cita_id', '!=', $request->cita_id)
        ->whereIn('estado', ['Pendiente', 'Confirmada'])
        ->exists();

    if ($ocupada) {
        return back()->with('error', 'Ese horario ya está ocupado.');
    }

    $cita = Cita::find($request->cita_id);

    if (!$cita) {
        return back()->with('error', 'La cita no existe.');
    }

    $cita->update([
        'fecha'   => $request->fecha,
        'hora'    => $request->hora,
        'barbero' => $request->barbero,
        'estado'  => 'Pendiente',
    ]);

    $cliente = Cliente::find($cita->cliente_id);

    if ($cliente && !empty($cliente->correo) && !str_starts_with($cliente->correo, 'guest_')) {
        Mail::to($cliente->correo)->send(
            new \App\Mail\ReagendarCita(
                $cliente->nombre . ' ' . $cliente->apellido_p,
                $cita->barbero,
                $cita->fecha,
                substr($cita->hora, 0, 5),
                $cita->cita_id
            )
        );
    }

    return back()->with('success', 'Tu cita fue reagendada correctamente.');
}

}
