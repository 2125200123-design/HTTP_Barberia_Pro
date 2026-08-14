<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductoController extends Controller
{
    private $api = 'http://127.0.0.1:8000/api';

    public function index()
    {
        $response = Http::get($this->api . '/productos');

        if (!$response->successful()) {
            return back()->with(
                'error',
                'No se pudieron obtener los productos de la API.'
            );
        }

        $productos = $response->json();

        return view('Productos.productos', compact('productos'));
    }

    public function show($id)
    {
        $response = Http::get(
            $this->api . '/productos/' . $id
        );

        if (!$response->successful()) {
            return redirect('/productos')
                ->with(
                    'error',
                    'No se pudo obtener el producto.'
                );
        }

        $producto = $response->json();

        return view('Productos.show', compact('producto'));
    }

    public function create()
    {
        return view('Productos.edit');
    }

    public function edit($id)
    {
        $response = Http::get(
            $this->api . '/productos/' . $id
        );

        if (!$response->successful()) {
            return redirect()
                ->route('productos.index')
                ->with(
                    'error',
                    'No se pudo obtener el producto para editar.'
                );
        }

        $producto = (object) $response->json();

        return view(
            'Productos.edit',
            compact('producto')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'existencia' => 'required|integer|min:0',

            'imagen1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'imagen2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'imagen3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $http = Http::asMultipart();

        $http = $http
            ->attach(
                'nombre',
                $request->nombre
            )
            ->attach(
                'categoria',
                $request->categoria
            )
            ->attach(
                'precio',
                $request->precio
            )
            ->attach(
                'existencia',
                $request->existencia
            );

        foreach (['imagen1', 'imagen2', 'imagen3'] as $imagen) {

            if ($request->hasFile($imagen)) {

                $archivo = $request->file($imagen);

                $http->attach(
                    $imagen,
                    file_get_contents($archivo->getRealPath()),
                    $archivo->getClientOriginalName()
                );
            }
        }

        $response = $http->post(
            $this->api . '/productos'
        );

        if (!$response->successful()) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'No se pudo crear el producto.'
                );
        }

        return redirect()
            ->route('productos.index')
            ->with(
                'success',
                'Producto creado correctamente.'
            );
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required|string|max:100',
        'categoria' => 'required|string|max:50',
        'precio' => 'required|numeric|min:0',
        'existencia' => 'required|integer|min:0',

        'imagen1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'imagen2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'imagen3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);


    $http = Http::asMultipart();


    $http->attach(
        'nombre',
        $request->nombre
    );

    $http->attach(
        'categoria',
        $request->categoria
    );

    $http->attach(
        'precio',
        $request->precio
    );

    $http->attach(
        'existencia',
        $request->existencia
    );


    foreach (['imagen1', 'imagen2', 'imagen3'] as $imagen) {

        if ($request->hasFile($imagen)) {

            $archivo = $request->file($imagen);

            $http->attach(
                $imagen,
                file_get_contents($archivo->getRealPath()),
                $archivo->getClientOriginalName()
            );
        }
    }

    $http->attach(
        '_method',
        'PUT'
    );


    $response = $http->post(
        $this->api . '/productos/' . $id
    );


    if (!$response->successful()) {

        return back()
            ->withInput()
            ->with(
                'error',
                'No se pudo actualizar el producto.'
            );
    }


    return redirect()
        ->route('productos.index')
        ->with(
            'success',
            'Producto actualizado correctamente.'
        );
}

    public function destroy($id)
    {
        $response = Http::delete(
            $this->api . '/productos/' . $id
        );

        if (!$response->successful()) {

            return redirect()
                ->route('productos.index')
                ->with(
                    'error',
                    'No se pudo eliminar el producto.'
                );
        }

        return redirect()
            ->route('productos.index')
            ->with(
                'success',
                'Producto eliminado correctamente.'
            );
    }
}