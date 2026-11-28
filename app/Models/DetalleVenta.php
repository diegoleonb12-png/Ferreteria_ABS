<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalles_ventas';
    protected $primaryKey = 'id_detalle_venta';
    public $timestamps = false;
    protected $fillable = ['id_venta', 'id_producto', 'cantidad', 'precio_unitario'];

    public function getSubtotalAttribute()
    {
        return $this->cantidad * $this->precio_unitario;
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'id_venta', 'id_venta');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
