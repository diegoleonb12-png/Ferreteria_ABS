<?php

namespace App\Http\Controllers;

use App\Models\Presentacion;

class PresentacionController extends CatalogoController
{
    protected function modelo(): string { return Presentacion::class; }
    protected function titulo(): string { return 'Presentaciones'; }
    protected function ruta(): string { return 'presentaciones'; }

}
