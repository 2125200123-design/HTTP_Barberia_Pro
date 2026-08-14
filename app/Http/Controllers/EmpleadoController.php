<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmpleadoController extends Controller
{
    public function showLogin()
    {
        return view('Login.login');
    }

    public function showRegister()
    {
        return view('Login.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $email = trim($request->email);
        $password = $request->password;

        $cliente = Cliente::where('correo', $email)->first();
        if ($cliente && Hash::check($password, $cliente->contrasena)) {
            session([
                'role' => 'cliente',
                'email' => $cliente->correo,
                'user_id' => $cliente->cliente_id
            ]);
            return redirect('/inicio');
        }

        $empleado = Empleado::join('correos', 'empleados.empleado_id', '=', 'correos.empleado_id')
            ->where('correos.correo', $email)
            ->select('empleados.*', 'correos.correo')
            ->first();

        if ($empleado && Hash::check($password, $empleado->contrasena)) {
            $rol = strtolower($empleado->rol);

            session([
                'role' => $empleado->rol,
                'email' => $empleado->correo,
                'user_id' => $empleado->empleado_id
            ]);

            if (in_array($rol, ['administrador', 'gerente'])) {
                return redirect('/admin');
            }
            return redirect('/inicio');
        }

        return back()->withInput()->with('error', 'Correo o contraseña incorrectos.');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_p' => 'required|string|max:50',
            'apellido_m' => 'nullable|string|max:50',
            'telefono' => 'required|string|max:15',
            'correo' => 'required|email|max:100|unique:clientes,correo',
            'contrasena' => 'required|string|min:6|confirmed',
        ]);

        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'apellido_p' => $request->apellido_p,
            'apellido_m' => $request->apellido_m ?? '-',
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena),
        ]);

        session([
            'role' => 'cliente',
            'email' => $cliente->correo,
            'user_id' => $cliente->cliente_id
        ]);

        return redirect('/inicio');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }

    public function index()
    {
        $empleados = Empleado::with('correo')->get();
        return view('Empleado.index', compact('empleados'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required|max:50',
            'apellido_p'=>'required|max:50',
            'apellido_m'=>'required|max:50',
            'telefono'=>'required|max:15',
            'rfc'=>'required|max:13',
            'domicilio'=>'required|max:150',
            'correo'=>'required|email',
            'contrasena'=>'required|min:6|confirmed',
            'rol'=>'required',
            'imagen_emp'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $empleado = new Empleado();
        $empleado->nombre = $request->nombre;
        $empleado->apellido_p = $request->apellido_p;
        $empleado->apellido_m = $request->apellido_m;
        $empleado->telefono = $request->telefono;
        $empleado->rfc = $request->rfc;
        $empleado->domicilio = $request->domicilio;
        $empleado->contrasena = bcrypt($request->contrasena);
        $empleado->rol = $request->rol;
        $empleado->save();

        if ($request->hasFile('imagen_emp')) {
            $archivo = $request->file('imagen_emp');
            $rol = $empleado->rol;
            $nombreArchivo = strtolower($rol) . '_' . $empleado->empleado_id . '.' . $archivo->getClientOriginalExtension();
            $carpetaDestino = public_path('img/Empleados/' . $rol);

            if (!file_exists($carpetaDestino)) {
                mkdir($carpetaDestino, 0777, true);
            }

            $archivo->move($carpetaDestino, $nombreArchivo);
            $empleado->imagen_emp = 'img/Empleados/' . $rol . '/' . $nombreArchivo;
            $empleado->save();
        } else {
            $empleado->imagen_emp = 'img/Empleados/' . $empleado->rol . '/Default.jpg';
            $empleado->save();
        }

        $empleado->correo()->create([
            'correo'=>$request->correo
        ]);

        return redirect()
            ->route('Empleado.index')
            ->with('success','Empleado registrado correctamente');
    }

    public function update(Request $request, Empleado $empleado)
    {
        $request->validate([
            'nombre'=>'required|max:50',
            'apellido_p'=>'required|max:50',
            'apellido_m'=>'required|max:50',
            'telefono'=>'required|max:15',
            'rfc'=>'required|max:13',
            'domicilio'=>'required|max:150',
            'correo'=>'required|email',
            'rol'=>'required',
            'imagen_emp'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $empleado->update($request->only([
            'nombre','apellido_p','apellido_m','telefono','rfc','domicilio','rol'
        ]));

        if ($request->hasFile('imagen_emp')) {
            $archivo = $request->file('imagen_emp');
            $rol = $empleado->rol;

            $nombreArchivo = strtolower($rol) . '_' . $empleado->empleado_id . '.' . $archivo->getClientOriginalExtension();
            $carpetaDestino = public_path('img/Empleados/' . $rol);

            if (!file_exists($carpetaDestino)) {
                mkdir($carpetaDestino, 0777, true);
            }

            $archivo->move($carpetaDestino, $nombreArchivo);

            $empleado->imagen_emp = 'img/Empleados/' . $rol . '/' . $nombreArchivo;
            $empleado->save();
        } else {
            $empleado->imagen_emp = 'img/Empleados/' . $empleado->rol . '/Default.jpg';
            $empleado->save();
        }

        return redirect()
            ->route('empleados.index')
            ->with('success','Empleado actualizado correctamente');
    }

    public function destroy(Empleado $empleado)
    {
        $empleado->delete();
        return redirect()
            ->route('empleados.index')
            ->with('success','Empleado eliminado correctamente');
    }
    public function edit(Empleado $empleado)
    {
        return view('Empleado.edit', compact('empleado'));
    }
    public function show(Empleado $empleado)
    {
        return view('Empleado.edit', compact('empleado'));
    }

}