@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('title', 'Iniciar sesión | SmartTransit')

@section('auth_header', 'Iniciar sesión en SmartTransit')

@section('auth_body')
    <form action="{{ route('login') }}" method="POST" autocomplete="off">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required autofocus placeholder="admin@smarttransit.com">
            @error('email')
                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input id="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password" required autocomplete="current-password" placeholder="••••••••">
            @error('password')
                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Recordarme</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Ingresar
        </button>
    </form>
@endsection

@section('auth_footer')
    @if (Route::has('password.request'))
        <a class="text-muted small" href="{{ route('password.request') }}">
            ¿Olvidaste tu contraseña?
        </a>
    @endif
@endsection
