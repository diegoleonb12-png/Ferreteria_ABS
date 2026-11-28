<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $table = 'movimientos';
    protected $primaryKey = 'id_movimiento';
    public $timestamps = false;
    protected $fillable = ['id_producto', 'tipo_mov', 'fecha', 'cantidad'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime'];
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
