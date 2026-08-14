<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $primaryKey = 'venta_id';

    public $timestamps = false;

    protected $fillable = [
        'subtotal',
        'descuento',
        'total',
        'fecha',
        'cliente_id',
        'empleado_id',
        'metodo_pago',
        'estado_pago',
        'paypal_order_id',
        'paypal_capture_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'cliente_id');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id', 'empleado_id');
    }

    public function productos()
    {
        return $this->belongsToMany(
            Producto::class,
            'detalle_venta',
            'venta_id',
            'producto_id'
        )->withPivot('cantidad');
    }
}