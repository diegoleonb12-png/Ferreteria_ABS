<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;


abstract class CatalogoController extends Controller
{
    abstract protected function modelo(): string;   
    abstract protected function titulo(): string;   
    abstract protected function ruta(): string;     

    protected function maxNombre(): int
    {
        return 100;
    }

    protected function maxDescripcion(): int
    {
        return 65000;
    }

    public function index()
    {
        $m = $this->modelo();
        return view('catalogos.index', [
            'registros' => $m::orderBy('nombre')->paginate(15),
            'titulo'    => $this->titulo(),
            'ruta'      => $this->ruta(),
        ]);
    }

    public function create()
    {
        $m = $this->modelo();
        return view('catalogos.form', ['registro' => new $m(), 'titulo' => $this->titulo(), 'ruta' => $this->ruta()]);
    }

    public function store(Request $request)
    {
        $m = $this->modelo();
        $m::create($this->validar($request));
        return redirect()->route($this->ruta() . '.index')->with('ok', 'Registro creado.');
    }

    public function edit($id)
    {
        $m = $this->modelo();
        return view('catalogos.form', ['registro' => $m::findOrFail($id), 'titulo' => $this->titulo(), 'ruta' => $this->ruta()]);
    }

    public function update(Request $request, $id)
    {
        $m = $this->modelo();
        $m::findOrFail($id)->update($this->validar($request));
        return redirect()->route($this->ruta() . '.index')->with('ok', 'Registro actualizado.');
    }

    public function destroy($id)
    {
        $m = $this->modelo();
        try {
            $m::findOrFail($id)->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: está siendo usado por otros registros.');
        }
        return redirect()->route($this->ruta() . '.index')->with('ok', 'Registro eliminado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre'      => 'required|string|max:' . $this->maxNombre(),
            'descripcion' => 'nullable|string|max:' . $this->maxDescripcion(),
        ]);
    }
}
