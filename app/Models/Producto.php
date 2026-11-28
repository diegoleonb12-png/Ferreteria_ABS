<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    
    public const STOCK_MINIMO = 5;

    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock', 'id_categoria', 'id_marca', 'id_presentacion'];

    public function getBajoStockAttribute(): bool
    {
        return $this->stock <= self::STOCK_MINIMO;
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca', 'id_marca');
    }

    public function presentacion()
    {
        return $this->belongsTo(Presentacion::class, 'id_presentacion', 'id_presentacion');
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class, 'id_producto', 'id_producto');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto', 'id_producto');
    }
}
