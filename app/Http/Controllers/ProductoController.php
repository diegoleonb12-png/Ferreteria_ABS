<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Movimiento;
use App\Models\Presentacion;
use App\Models\Producto;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $productos = Producto::with(['categoria', 'marca', 'presentacion'])
            ->when($request->q, fn ($q, $b) => $q->where('nombre', 'like', "%{$b}%"))
            ->when($request->id_categoria, fn ($q, $c) => $q->where('id_categoria', $c))
            ->when($request->id_marca, fn ($q, $m) => $q->where('id_marca', $m))
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('productos.index', [
            'productos'  => $productos,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'marcas'     => Marca::orderBy('nombre')->get(),
        ]);
    }

    public function create()
    {
        return view('productos.form', ['producto' => new Producto()] + $this->listas());
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos) {
            $producto = Producto::create($datos);
            if ($producto->stock > 0) {
                Movimiento::create([
                    'id_producto' => $producto->id_producto,
                    'tipo_mov'    => 'ENTRADA',
                    'fecha'       => now(),
                    'cantidad'    => $producto->stock,
                ]);
            }
        });

        return redirect()->route('productos.index')->with('ok', 'Producto creado.');
    }

    public function edit(Producto $producto)
    {
        return view('productos.form', ['producto' => $producto] + $this->listas());
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($producto, $datos) {
            $anterior = $producto->stock;
            $producto->update($datos);

            
            if ($producto->stock !== $anterior) {
                Movimiento::create([
                    'id_producto' => $producto->id_producto,
                    'tipo_mov'    => 'AJUSTE',
                    'fecha'       => now(),
                    'cantidad'    => $producto->stock - $anterior,
                ]);
            }
        });

        return redirect()->route('productos.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        try {
            $producto->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: el producto tiene ventas registradas.');
        }
        return redirect()->route('productos.index')->with('ok', 'Producto eliminado.');
    }

    private function listas(): array
    {
        return [
            'categorias'     => Categoria::orderBy('nombre')->get(),
            'marcas'         => Marca::orderBy('nombre')->get(),
            'presentaciones' => Presentacion::orderBy('nombre')->get(),
        ];
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre'          => 'required|string|max:150',
            'descripcion'     => 'nullable|string',
            'precio'          => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'id_categoria'    => 'required|exists:categorias,id_categoria',
            'id_marca'        => 'required|exists:marcas,id_marca',
            'id_presentacion' => 'required|exists:presentaciones,id_presentacion',
        ]);
    }
}
