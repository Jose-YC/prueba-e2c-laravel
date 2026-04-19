@extends('layouts.app')
@section('title', 'Iniciar Sesión')

@section('content')
<div class="auth-shell">
    <div class="auth-backdrop" aria-hidden="true"></div>

    <header class="auth-topbar">
        <a class="brand" href="{{ url('/') }}" aria-label="Volver al inicio">
            <span class="brand-mark">L</span>
            <span>
                <strong>{{ config('app.name', 'Laravel') }}</strong>
                <small>acceso privado</small>
            </span>
        </a>

        <nav class="topnav" aria-label="Navegación de acceso">
            <a href="{{ url('/') }}">Ir al home</a>
            <a href="{{ route('register') }}">Crear cuenta</a>
        </nav>

        <div class="topbar-actions">
            <a class="button button-ghost" href="{{ url('/') }}">Home</a>
            <a class="button button-solid" href="{{ route('register') }}">Registro</a>
        </div>
    </header>

    <main class="auth-main">
        <section class="auth-card">
            <p class="section-label">Bienvenido</p>
            <h1 class="auth-title">Entrar al panel con una presencia más limpia.</h1>
            <p class="auth-subtitle">
                Usa tus credenciales para continuar. Si todavía no tienes cuenta, puedes crearla desde el enlace de registro.
            </p>

            @if ($errors->any())
                <div class="auth-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="@error('email') is-invalid @enderror"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="@error('password') is-invalid @enderror"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <label class="checkbox" for="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Recordarme</span>
                </label>

                <button type="submit" class="button button-solid auth-submit">Entrar</button>
            </form>

            <div class="auth-links">
                <a class="auth-switch" href="{{ route('register') }}">No tengo cuenta</a>
                <a href="{{ url('/') }}">Volver al inicio</a>
            </div>
        </section>

        <aside class="auth-hero">
            <p class="section-label">Acceso</p>
            <h1>Una interfaz sobria, cercana a la home y sin ruido visual.</h1>
            <p>
                Mantiene la misma paleta, la misma tipografía y el mismo tono editorial para que el salto entre la landing y el acceso no se sienta cortado.
            </p>

            <ul class="auth-pill-list" aria-label="Accesos rápidos">
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li><a href="{{ route('register') }}">Registro</a></li>
                <li><a href="mailto:hello@example.com">Contacto</a></li>
            </ul>

            <div class="auth-note">
                <strong>¿Sin cuenta todavía?</strong>
                <p>Pasa al registro y completa el alta en un flujo corto. Luego podrás volver aquí cuando quieras.</p>
                <small><a href="{{ route('register') }}">Ir al panel de registro</a></small>
            </div>
        </aside>
    </main>
</div>
@endsection