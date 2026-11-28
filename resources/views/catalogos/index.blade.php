@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>{{ $titulo }}</h3>
    <a href="{{ route($ruta . '.create') }}" class="btn btn-primary">Agregar</a>
</div>
<table class="table table-striped bg-white">
    <thead><tr><th>#</th><th>Nombre</th><th>Descripción</th><th></th></tr></thead>
    <tbody>
    @forelse ($registros as $r)
        <tr>
            <td>{{ $r->getKey() }}</td>
            <td>{{ $r->nombre }}</td>
            <td>{{ $r->descripcion }}</td>
            <td class="text-end">
                <a href="{{ route($ruta . '.edit', $r->getKey()) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                <form method="POST" action="{{ route($ruta . '.destroy', $r->getKey()) }}" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Sin registros.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $registros->links('pagination::bootstrap-5') }}
@endsection
