<?php

namespace App\Http\Controllers;

use App\Models\Marca;

class MarcaController extends CatalogoController
{
    protected function modelo(): string { return Marca::class; }
    protected function titulo(): string { return 'Marcas'; }
    protected function ruta(): string { return 'marcas'; }

}
