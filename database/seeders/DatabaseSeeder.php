<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\MetodoPago;
use App\Models\Movimiento;
use App\Models\Presentacion;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'nombre' => 'Administrador', 'apellido' => 'ABS', 'telefono' => '3000000000', 'contrasena' => 'admin123',
        ]);

        foreach (['Efectivo' => 'Pago en caja', 'Tarjeta' => 'Débito o crédito', 'Transferencia' => 'Nequi, Daviplata o bancaria'] as $n => $d) {
            MetodoPago::create(['nombre' => $n, 'descripcion' => $d]);
        }

        foreach (['Herramientas', 'Construcción', 'Fontanería', 'Electricidad', 'Pinturas'] as $n) {
            Categoria::create(['nombre' => $n]);
        }
        foreach (['Truper', 'Stanley', 'Bellota', 'Pavco', 'Argos', 'Centelsa', 'Pintuco'] as $n) {
            Marca::create(['nombre' => $n]);
        }
        foreach (['Unidad', 'Caja x100', 'Bulto', 'Metro', 'Galón'] as $n) {
            Presentacion::create(['nombre' => $n]);
        }

        $cat  = Categoria::pluck('id_categoria', 'nombre');
        $mar  = Marca::pluck('id_marca', 'nombre');
        $pres = Presentacion::pluck('id_presentacion', 'nombre');

        $productos = [
            ['Martillo de uña 16 oz', 'Herramientas', 'Truper', 'Unidad', 28000, 25],
            ['Destornillador plano', 'Herramientas', 'Stanley', 'Unidad', 9000, 40],
            ['Cemento gris 50 kg', 'Construcción', 'Argos', 'Bulto', 32000, 60],
            ['Tornillo drywall', 'Construcción', 'Truper', 'Caja x100', 12000, 4],
            ['Chazo plástico', 'Construcción', 'Bellota', 'Caja x100', 6000, 50],
            ['Tubo PVC 1/2" x 6 m', 'Fontanería', 'Pavco', 'Unidad', 14000, 35],
            ['Cable THHN #12', 'Electricidad', 'Centelsa', 'Metro', 3200, 200],
            ['Vinilo blanco', 'Pinturas', 'Pintuco', 'Galón', 62000, 18],
        ];

        foreach ($productos as [$nombre, $c, $m, $p, $precio, $stock]) {
            $prod = Producto::create([
                'nombre' => $nombre, 'precio' => $precio, 'stock' => $stock,
                'id_categoria' => $cat[$c], 'id_marca' => $mar[$m], 'id_presentacion' => $pres[$p],
            ]);
            Movimiento::create(['id_producto' => $prod->id_producto, 'tipo_mov' => 'ENTRADA', 'fecha' => now(), 'cantidad' => $stock]);
        }
    }
}
