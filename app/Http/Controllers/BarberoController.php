<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class BarberoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barberos = Empleado::where('rol', 'Barbero')->get();

        return view('barberos.barberos', compact('barberos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:50',
            'apellido_p' => 'required|max:50',
            'apellido_m' => 'required|max:50',
            'telefono' => 'required|max:15',
            'rfc' => 'required|max:13',
            'domicilio' => 'required|max:150',
            'correo' => 'required|email|unique:correos,correo',
            'puesto' => 'required|in:Administrador,Gerente,Barbero',
            'contrasena' => 'required|confirmed|min:6',
            'imagen_emp' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $empleado = new Empleado();

        $empleado->nombre = $request->nombre;
        $empleado->apellido_p = $request->apellido_p;
        $empleado->apellido_m = $request->apellido_m;
        $empleado->telefono = $request->telefono;
        $empleado->rfc = strtoupper($request->rfc);
        $empleado->domicilio = $request->domicilio;
        $empleado->contrasena = Hash::make($request->contrasena);
        $empleado->puesto = $request->puesto;
        $empleado->imagen_emp = '';

        $empleado->save();

        if ($request->hasFile('imagen_emp')) {

            $carpeta = public_path('img/Empleados/' . $request->puesto);

            if (!file_exists($carpeta)) {
                mkdir($carpeta, 0777, true);
            }

            $archivo = $request->file('imagen_emp');

            $extension = $archivo->getClientOriginalExtension();

            $nombreArchivo = strtolower($request->puesto) . '_' . $empleado->empleado_id . '.' . $extension;

            $archivo->move($carpeta, $nombreArchivo);

            $empleado->imagen_emp = 'img/Empleados/' . $request->puesto . '/' . $nombreArchivo;

            $empleado->save();
        } else {

            $empleado->imagen_emp = 'img/Empleados/Default.jpg';

            $empleado->save();
        }

        Correo::create([
            'correo' => $request->correo,
            'empleado_id' => $empleado->empleado_id
        ]);

        return redirect('/admin')
            ->with('success', 'Empleado registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
