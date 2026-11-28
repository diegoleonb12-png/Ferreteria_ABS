@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-1">Ferretería ABS Chipaque</h4>
                <p class="text-muted">Iniciar sesión</p>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input name="telefono" class="form-control" value="{{ old('telefono') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Entrar</button>
                    <div class="text-center mt-3"><a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a></div>
                    <div class="text-center mt-3"><a href="{{ route('register') }}">¿No tienes cuenta? Regístrate</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
