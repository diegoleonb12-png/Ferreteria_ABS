<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $productos = Producto::with(['categoria', 'marca', 'presentacion'])
            ->when($request->boolean('bajo'), fn ($q) => $q->where('stock', '<=', Producto::STOCK_MINIMO))
            ->orderBy('stock')
            ->paginate(15)
            ->withQueryString();

        return view('inventario.index', [
            'productos'   => $productos,
            'todos'       => Producto::orderBy('nombre')->get(['id_producto', 'nombre', 'stock']),
            'movimientos' => Movimiento::with('producto')->orderByDesc('fecha')->orderByDesc('id_movimiento')->limit(15)->get(),
        ]);
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_producto' => 'required|exists:productos,id_producto',
            'tipo_mov'    => 'required|in:ENTRADA,SALIDA,AJUSTE',
            'cantidad'    => 'required|integer|not_in:0',
        ]);

        if ($data['tipo_mov'] !== 'AJUSTE' && $data['cantidad'] < 0) {
            throw ValidationException::withMessages(['cantidad' => 'Para entradas y salidas la cantidad debe ser positiva.']);
        }

        DB::transaction(function () use ($data) {
            $producto = Producto::where('id_producto', $data['id_producto'])->lockForUpdate()->firstOrFail();

            $delta = match ($data['tipo_mov']) {
                'ENTRADA' => $data['cantidad'],
                'SALIDA'  => -$data['cantidad'],
                'AJUSTE'  => $data['cantidad'],
            };

            if ($producto->stock + $delta < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => "El stock de «{$producto->nombre}» no puede quedar negativo (actual: {$producto->stock}).",
                ]);
            }

            $producto->update(['stock' => $producto->stock + $delta]);

            Movimiento::create([
                'id_producto' => $producto->id_producto,
                'tipo_mov'    => $data['tipo_mov'],
                'fecha'       => now(),
                'cantidad'    => $data['cantidad'],
            ]);
        });

        return redirect()->route('inventario.index')->with('ok', 'Movimiento registrado y stock actualizado.');
    }
}
