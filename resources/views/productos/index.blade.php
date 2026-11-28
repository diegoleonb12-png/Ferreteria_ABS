@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Productos</h3>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">Nuevo producto</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nombre"></div>
    <div class="col-md-3">
        <select name="id_categoria" class="form-select">
            <option value="">Todas las categorías</option>
            @foreach ($categorias as $c)
                <option value="{{ $c->id_categoria }}" @selected(request('id_categoria') == $c->id_categoria)>{{ $c->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="id_marca" class="form-select">
            <option value="">Todas las marcas</option>
            @foreach ($marcas as $m)
                <option value="{{ $m->id_marca }}" @selected(request('id_marca') == $m->id_marca)>{{ $m->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filtrar</button></div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Producto</th><th>Categoría</th><th>Marca</th><th>Presentación</th><th class="text-end">Precio</th><th class="text-end">Stock</th><th></th></tr></thead>
    <tbody>
    @forelse ($productos as $p)
        <tr>
            <td>{{ $p->id_producto }}</td>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->categoria->nombre }}</td>
            <td>{{ $p->marca->nombre }}</td>
            <td>{{ $p->presentacion->nombre }}</td>
            <td class="text-end">${{ number_format($p->precio, 0, ',', '.') }}</td>
            <td class="text-end">{{ $p->stock }} @if ($p->bajo_stock) <span class="badge bg-warning text-dark">Bajo</span> @endif</td>
            <td class="text-end">
                <a href="{{ route('productos.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                <form method="POST" action="{{ route('productos.destroy', $p) }}" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Sin productos.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $productos->links('pagination::bootstrap-5') }}
@endsection
