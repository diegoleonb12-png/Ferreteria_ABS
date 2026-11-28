@extends('layouts.app')
@section('content')
<h3>{{ $registro->exists ? 'Editar' : 'Agregar' }} · {{ $titulo }}</h3>
<form method="POST" class="card card-body mt-3"
      action="{{ $registro->exists ? route($ruta . '.update', $registro->getKey()) : route($ruta . '.store') }}">
    @csrf
    @if ($registro->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" value="{{ old('nombre', $registro->nombre) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $registro->descripcion) }}</textarea>
    </div>
    <div>
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route($ruta . '.index') }}" class="btn btn-link">Cancelar</a>
    </div>
</form>
@endsection
