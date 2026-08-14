<?php

use App\Http\Controllers\BarberoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ControladorAdmin;
use App\Http\Controllers\ControladorAutenticacion;
use App\Http\Controllers\ControladorCarrito;
use App\Http\Controllers\ControladorCita;
use App\Http\Controllers\ControladorIdioma;
use App\Http\Controllers\ControladorPagina;
use App\Http\Controllers\PaypalController;
use Illuminate\Support\Facades\Route;


Route::controller(ControladorIdioma::class)->group(function () {

    Route::post('/api/locale', 'update');

    Route::get('/locale/{locale}', 'switch');

});



Route::controller(ControladorAutenticacion::class)->group(function () {

    Route::get('/login', 'showLogin');

    Route::get('/register', 'showRegister');

    Route::post('/login', 'login');

    Route::post('/register', 'register');

    Route::get('/logout', 'logout');

});


Route::controller(ControladorPagina::class)->group(function () {

    Route::get('/', 'index');

    Route::get('/inicio', 'inicio');

    Route::get('/carrito', 'carrito');

    Route::get('/admin', 'admin');

    Route::get('/citas', 'citas');

    Route::get('/Gestion_de_citas', 'gestionCitas');

    Route::get('/pagos', 'pagos');

    Route::get('/ventas', 'ventas');
    

});


Route::resource('barberos', BarberoController::class);


Route::get('/carrito', [
    ControladorCarrito::class,
    'index'
])->name('carrito.index');


Route::post('/carrito/agregar', [
    ControladorCarrito::class,
    'add'
])->name('carrito.agregar');


Route::put('/carrito/actualizar/{producto_id}', [
    ControladorCarrito::class,
    'update'
])->name('carrito.actualizar');


Route::delete('/carrito/eliminar/{producto_id}', [
    ControladorCarrito::class,
    'remove'
])->name('carrito.eliminar');


Route::delete('/carrito/vaciar', [
    ControladorCarrito::class,
    'clear'
])->name('carrito.vaciar');


/*
Route::post('/carrito/comprar', [
    ControladorCarrito::class,
    'buy'
]);

Route::post('/paypal/confirmar', [
    ControladorCarrito::class,
    'confirmarPayPal'
]);
*/
Route::post('/carrito/efectivo', [
    ControladorCarrito::class,
    'confirmarEfectivo'
])->name('carrito.efectivo');


Route::controller(ControladorCita::class)->group(function () {

    Route::post('/citas/agendar', 'agendar');

    Route::get('/mis-citas', 'misCitas')
        ->name('mis.citas');

    Route::post('/citas/{cita}/cancelar', 'cancel')
        ->name('citas.cancelar');

    Route::get('/citas/{cita}/reagendar', 'formReagendar')
        ->name('citas.reagendar.form');

    Route::post('/reagendar-cita', 'reagendar')
        ->name('citas.reagendar');

    Route::get('/horarios-disponibles', 'horariosDisponibles')
        ->name('horarios.disponibles');

});


/*
Route::post('/paypal/create-order', [
    PaypalController::class,
    'createOrder'
]);

Route::post('/paypal/capture-order', [
    PaypalController::class,
    'captureOrder'
]);
*/


Route::middleware('rol:gerente,administrador')->group(function () {

    Route::controller(ControladorPagina::class)->group(function () {

        Route::get('/admin', 'admin');

        Route::get('/Gestion_de_citas', 'gestionCitas');

    });


    Route::controller(ControladorAdmin::class)->group(function () {

        Route::post('/admin/crear-usuario', 'createUser');

        Route::post('/admin/crear-empleado', 'storeEmpleado')
            ->name('admin.storeEmpleado');

    });


    Route::resource('empleados', EmpleadoController::class);

});


Route::get('/productos', [
    ProductoController::class,
    'index'
])->name('productos.index');

Route::get('/productos/create', [
    ProductoController::class,
    'create'
])->name('productos.create');

Route::post('/productos', [
    ProductoController::class,
    'store'
])->name('productos.store');

Route::get('/productos/{id}/edit', [
    ProductoController::class,
    'edit'
])->name('productos.edit');

Route::get('/productos/{id}', [
    ProductoController::class,
    'show'
])->name('productos.show');

Route::put('/productos/{id}', [
    ProductoController::class,
    'update'
])->name('productos.update');

Route::delete('/productos/{id}', [
    ProductoController::class,
    'destroy'
])->name('productos.destroy');
