<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ControladorAdmin extends Controller
{
    private function verificarAdministrador()
    {
        if (!in_array(session('role'), ['administrador', 'gerente'])) {
            abort(403, 'No tienes permisos para realizar esta acción.');
        }
    }

    public function admin()
    {
        $this->verificarAdministrador();

        return view('Admin.admin');
    }

    public function createUser(Request $request)
    {
        $this->verificarAdministrador();

        $request->validate([
            'nombre' => 'required',
            'rol' => 'required',
            'password' => 'required|confirmed'
        ]);

        return redirect('/admin')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function storeEmpleado(Request $request)
    {
        $this->verificarAdministrador();

        $request->validate([
            'nombre' => 'required|max:50',
            'apellido_p' => 'required|max:50',
            'apellido_m' => 'required|max:50',
            'telefono' => 'required|max:15',
            'rfc' => 'required|max:13|unique:empleados,rfc',
            'domicilio' => 'required|max:150',
            'correo' => 'required|email',
            'contrasena' => 'required|min:6|confirmed',
            'rol' => 'required|in:Gerente,Administrador,Barbero',
            'imagen_emp' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $empleado = new Empleado();

        $empleado->nombre = $request->nombre;
        $empleado->apellido_p = $request->apellido_p;
        $empleado->apellido_m = $request->apellido_m;
        $empleado->telefono = $request->telefono;
        $empleado->rfc = $request->rfc;
        $empleado->domicilio = $request->domicilio;
        $empleado->contrasena = Hash::make($request->contrasena);
        $empleado->rol = $request->rol;
        $empleado->imagen_emp = 'img/Empleados/' . $empleado->rol . '/Default.jpg';

        $empleado->save();

        if ($request->hasFile('imagen_emp')) {

            $archivo = $request->file('imagen_emp');
            $rol = $empleado->rol;

            $nombreArchivo = strtolower($rol) . '_' .
                $empleado->empleado_id . '.' .
                $archivo->getClientOriginalExtension();

            $carpetaDestino = public_path('img/Empleados/' . $rol);

            if (!file_exists($carpetaDestino)) {
                mkdir($carpetaDestino, 0777, true);
            }

            $archivo->move($carpetaDestino, $nombreArchivo);

            $empleado->imagen_emp =
                'img/Empleados/' . $rol . '/' . $nombreArchivo;

            $empleado->save();
        }

        DB::table('correos')->insert([
            'correo' => $request->correo,
            'empleado_id' => $empleado->empleado_id
        ]);

        return redirect('/admin')
            ->with('success', 'Empleado registrado correctamente.');
    }

    public function index()
    {
        $this->verificarAdministrador();

        $empleados = Empleado::with('correo')->get();

        return view('empleados.index', compact('empleados'));
    }
}