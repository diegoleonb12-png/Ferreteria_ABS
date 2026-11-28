<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id_venta';
    public $timestamps = false;
    protected $fillable = ['fecha', 'id_metodo_pago', 'id_usuario'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime'];
    }

    
    public function getTotalAttribute()
    {
        return $this->detalles->sum(fn ($d) => $d->cantidad * $d->precio_unitario);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'id_metodo_pago', 'id_metodo_pago');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta', 'id_venta');
    }
}
