<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class CategoriaController extends CatalogoController
{
    protected function modelo(): string { return Categoria::class; }
    protected function titulo(): string { return 'Categorías'; }
    protected function ruta(): string { return 'categorias'; }

}
