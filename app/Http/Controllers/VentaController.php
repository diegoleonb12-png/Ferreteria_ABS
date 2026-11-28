<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\MetodoPago;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['usuario', 'metodoPago', 'detalles'])
            ->orderByDesc('fecha')->orderByDesc('id_venta')
            ->paginate(15);

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        return view('ventas.form', [
            'venta'      => new Venta(),
            'lineas'     => [],
            'disponible' => [],
            'productos'  => Producto::orderBy('nombre')->get(),
            'metodos'    => MetodoPago::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data  = $this->validar($request);
        $items = $this->agrupar($data['items']);

        $venta = DB::transaction(function () use ($data, $items) {
            $venta = Venta::create([
                'fecha'          => now(),
                'id_metodo_pago' => $data['id_metodo_pago'],
                'id_usuario'     => Auth::id(),
            ]);
            $this->sincronizar($venta, $items);
            return $venta;
        });

        return redirect()->route('ventas.show', $venta)->with('ok', 'Venta registrada y stock actualizado.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['usuario', 'metodoPago', 'detalles.producto']);
        return view('ventas.show', compact('venta'));
    }

    public function edit(Venta $venta)
    {
        $venta->load('detalles');

        
        $disponible = $venta->detalles->pluck('cantidad', 'id_producto')->all();

        return view('ventas.form', [
            'venta'      => $venta,
            'lineas'     => $venta->detalles->map(fn ($d) => ['id_producto' => $d->id_producto, 'cantidad' => $d->cantidad])->all(),
            'disponible' => $disponible,
            'productos'  => Producto::orderBy('nombre')->get(),
            'metodos'    => MetodoPago::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Venta $venta)
    {
        $data  = $this->validar($request);
        $items = $this->agrupar($data['items']);

        DB::transaction(function () use ($venta, $data, $items) {
            $venta->update(['id_metodo_pago' => $data['id_metodo_pago']]);
            $this->sincronizar($venta, $items);
        });

        return redirect()->route('ventas.show', $venta)->with('ok', 'Venta actualizada y stock ajustado.');
    }

    
    public function destroy(Venta $venta)
    {
        DB::transaction(function () use ($venta) {
            foreach ($venta->detalles as $d) {
                $producto = Producto::where('id_producto', $d->id_producto)->lockForUpdate()->first();
                $producto->update(['stock' => $producto->stock + $d->cantidad]);
                Movimiento::create([
                    'id_producto' => $d->id_producto,
                    'tipo_mov'    => 'ENTRADA',
                    'fecha'       => now(),
                    'cantidad'    => $d->cantidad,
                ]);
            }
            $venta->delete(); 
        });

        return redirect()->route('ventas.index')->with('ok', 'Venta eliminada y stock restituido.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'id_metodo_pago'      => 'required|exists:metodos_pago,id_metodo_pago',
            'items'               => 'required|array|min:1',
            'items.*.id_producto' => 'required|exists:productos,id_producto',
            'items.*.cantidad'    => 'required|integer|min:1',
        ]);
    }

    
    private function agrupar(array $items): Collection
    {
        return collect($items)->groupBy('id_producto')->map(fn ($g) => (int) $g->sum('cantidad'));
    }

    
    private function sincronizar(Venta $venta, Collection $nuevo): void
    {
        $viejo = $venta->detalles()->get()->keyBy('id_producto');
        $ids   = $viejo->keys()->merge($nuevo->keys())->unique()->values();

        $productos = Producto::whereIn('id_producto', $ids)->lockForUpdate()->get()->keyBy('id_producto');

        foreach ($ids as $id) {
            $producto = $productos->get($id);
            $antes    = $viejo->get($id)?->cantidad ?? 0;
            $ahora    = $nuevo->get($id, 0);
            $dif      = $ahora - $antes;

            if ($dif === 0) {
                continue;
            }

            if ($dif > 0 && $producto->stock < $dif) {
                throw ValidationException::withMessages([
                    'items' => "Stock insuficiente para «{$producto->nombre}» (disponible: {$producto->stock}).",
                ]);
            }

            
            $producto->update(['stock' => $producto->stock - $dif]);

            Movimiento::create([
                'id_producto' => $id,
                'tipo_mov'    => $dif > 0 ? 'SALIDA' : 'ENTRADA',
                'fecha'       => now(),
                'cantidad'    => abs($dif),
            ]);
        }

        
        $venta->detalles()->delete();

        foreach ($nuevo as $id => $cantidad) {
            $venta->detalles()->create([
                'id_producto'     => $id,
                'cantidad'        => $cantidad,
                'precio_unitario' => $viejo->get($id)?->precio_unitario ?? $productos->get($id)->precio,
            ]);
        }
    }
}
