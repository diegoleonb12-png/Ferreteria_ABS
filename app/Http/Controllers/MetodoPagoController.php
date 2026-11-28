<?php

namespace App\Http\Controllers;

use App\Models\MetodoPago;

class MetodoPagoController extends CatalogoController
{
    protected function modelo(): string { return MetodoPago::class; }
    protected function titulo(): string { return 'Métodos de pago'; }
    protected function ruta(): string { return 'metodos-pago'; }
    protected function maxNombre(): int { return 50; }
    protected function maxDescripcion(): int { return 255; }
}
