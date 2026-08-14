<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ControladorAutenticacion extends Controller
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
        $email = trim($request->input('email'));
        $password = $request->input('password');

        // Buscar cliente
        $cliente = Cliente::where('correo', $email)->first();

        if ($cliente && Hash::check($password, $cliente->contrasena)) {

            session([
                'role' => 'cliente',
                'email' => $cliente->correo,
                'user_id' => $cliente->cliente_id
            ]);

            return redirect('/inicio');
        }

        // Buscar empleado
        $empleado = Empleado::join('correos', 'empleados.empleado_id', '=', 'correos.empleado_id')
            ->where('correos.correo', $email)
            ->select('empleados.*', 'correos.correo')
            ->first();

        if ($empleado && Hash::check($password, $empleado->contrasena)) {

            session([
                'role' => strtolower($empleado->rol),
                'email' => $empleado->correo,
                'user_id' => $empleado->empleado_id
            ]);
            

            if (in_array(strtolower($empleado->rol), ['administrador', 'gerente'])) {
                return redirect('/admin');
            }

            return redirect('/inicio');
        }

        return redirect('/login')->with('error', 'Credenciales incorrectas.');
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
            'rol' => 'cliente'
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
}