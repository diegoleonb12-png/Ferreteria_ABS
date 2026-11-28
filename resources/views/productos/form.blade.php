@extends('layouts.app')
@section('content')
<h3>{{ $producto->exists ? 'Editar' : 'Nuevo' }} producto</h3>
<form method="POST" class="card card-body mt-3"
      action="{{ $producto->exists ? route('productos.update', $producto) : route('productos.store') }}">
    @csrf
    @if ($producto->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" maxlength="150" value="{{ old('nombre', $producto->nombre) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion', $producto->descripcion) }}</textarea>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Categoría</label>
            <select name="id_categoria" class="form-select" required>
                <option value="">Seleccione…</option>
                @foreach ($categorias as $c)
                    <option value="{{ $c->id_categoria }}" @selected(old('id_categoria', $producto->id_categoria) == $c->id_categoria)>{{ $c->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Marca</label>
            <select name="id_marca" class="form-select" required>
                <option value="">Seleccione…</option>
                @foreach ($marcas as $m)
                    <option value="{{ $m->id_marca }}" @selected(old('id_marca', $producto->id_marca) == $m->id_marca)>{{ $m->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Presentación</label>
            <select name="id_presentacion" class="form-select" required>
                <option value="">Seleccione…</option>
                @foreach ($presentaciones as $p)
                    <option value="{{ $p->id_presentacion }}" @selected(old('id_presentacion', $producto->id_presentacion) == $p->id_presentacion)>{{ $p->nombre }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" min="0" name="precio" class="form-control" value="{{ old('precio', $producto->precio) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Stock</label>
            <input type="number" min="0" name="stock" class="form-control" value="{{ old('stock', $producto->stock ?? 0) }}" required>
            @if ($producto->exists)
                <div class="form-text">Si cambias el stock aquí se registra un movimiento de AJUSTE.</div>
            @endif
        </div>
    </div>

    <div>
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('productos.index') }}" class="btn btn-link">Cancelar</a>
    </div>
</form>
@endsection
