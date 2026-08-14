<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;

class ControladorPagina extends Controller
{
    public function index()
    {
        return view('Inicio.inicio');
    }

    public function inicio()
    {
        return view('Inicio.inicio');
    }

    public function carrito()
    {
        if (! session('role')) {
            return redirect('/login');
        }

        if (! in_array(session('role'), ['cliente', 'usuario', 'administrador', 'gerente'], true)) {
            return redirect('/inicio');
        }

        $cart = session('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['qty']);
        }
        $iva = round($subtotal * 0.16, 2);
        $total = round($subtotal + $iva, 2);

        return view('Pagos.carrito', compact('cart', 'subtotal', 'iva', 'total'));
    }

    public function admin()
    {
        if (! in_array(session('role'), ['administrador', 'gerente'], true)) {
            return redirect('/inicio');
        }

        return view('Administrador.admin');
    }

    public function citas()
    {
        if (session('role') && ! in_array(session('role'), ['cliente', 'usuario', 'administrador', 'gerente'], true)) {
            return redirect('/inicio');
        }

        $cliente = null;
        if (session('email')) {
            $cliente = \App\Models\Cliente::where('correo', session('email'))->first();
        }

        return view('Citas.citas', compact('cliente'));
    }

    public function pagos()
    {
        $ventas = \App\Models\Venta::with('cliente')
            ->orderBy('venta_id', 'desc')
            ->get();

        return view('Pagos.pagos', compact('ventas'));
    }

    public function ventas()
    {
        $ventas = collect();

        if (session('role') === 'gerente') {

            $ventas = \App\Models\Venta::with(['cliente', 'empleado'])
                ->orderBy('venta_id', 'desc')
                ->get();

        } elseif (session('role') === 'administrador') {

            $empleado = \App\Models\Empleado::where(
                'correo',
                session('email')
            )->first();

            if ($empleado) {

                $ventas = \App\Models\Venta::with(['cliente', 'empleado'])
                    ->where(
                        'empleado_id',
                        $empleado->empleado_id
                    )
                    ->orderBy('venta_id', 'desc')
                    ->get();

            }

        } else {

            $cliente = \App\Models\Cliente::where(
                'correo',
                session('email')
            )->first();


            if ($cliente) {

                $ventas = \App\Models\Venta::with('cliente')
                    ->where(
                        'cliente_id',
                        $cliente->cliente_id
                    )
                    ->orderBy('venta_id', 'desc')
                    ->get();

            }

        }


        return view('Ventas.ventas', compact('ventas'));
    }

    public function gestionCitas()
    {
        if (! in_array(session('role'), ['administrador', 'gerente', 'usuario'], true)) {
            return redirect('/inicio');
        }

        $citas = \App\Models\Cita::with('cliente')->orderBy('fecha', 'asc')->get();
        $isUsuario = session('role') === 'usuario';

        return view('Gestion de citas.gestion_de_citas', compact('citas', 'isUsuario'));
    }
}
