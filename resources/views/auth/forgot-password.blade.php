@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-1">Recuperar contraseña</h4>
                <p class="text-muted">Confirma los datos asociados a tu cuenta.</p>
                <form method="POST" action="{{ route('password.verify') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Teléfono registrado</label>
                        <input name="telefono" class="form-control" value="{{ old('telefono') }}"
                               pattern="[0-9]{7,15}" title="Solo números, entre 7 y 15 dígitos" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido registrado</label>
                        <input name="apellido" class="form-control" value="{{ old('apellido') }}" maxlength="100" required>
                    </div>
                    <button class="btn btn-primary w-100">Verificar datos</button>
                    <div class="text-center mt-3"><a href="{{ route('login') }}">Volver al inicio de sesión</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
