@extends('layouts.app')
@section('title', 'Registro')

@section('content')
<div class="auth-shell">
    <div class="auth-backdrop" aria-hidden="true"></div>

    <header class="auth-topbar">
        <a class="brand" href="{{ url('/') }}" aria-label="Volver al inicio">
            <span class="brand-mark">L</span>
            <span>
                <strong>{{ config('app.name', 'Laravel') }}</strong>
                <small>alta de nuevos usuarios</small>
            </span>
        </a>

        <nav class="topnav" aria-label="Navegación de acceso">
            <a href="{{ url('/') }}">Ir al home</a>
            <a href="{{ route('login') }}">Iniciar sesión</a>
        </nav>

        <div class="topbar-actions">
            <a class="button button-ghost" href="{{ url('/') }}">Home</a>
            <a class="button button-solid" href="{{ route('login') }}">Login</a>
        </div>
    </header>

    <main class="auth-main">
        <section class="auth-card">
            <p class="section-label">Registro</p>
            <h1 class="auth-title">Crea tu cuenta con un formulario simple y legible.</h1>
            <p class="auth-subtitle">
                Completa tus datos y entra al panel. El diseño acompaña la home para que el sitio no se sienta como otra aplicación distinta.
            </p>

            @if ($errors->any())
                <div class="auth-alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <div class="field">
                    <label for="name">Nombre completo</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="@error('name') is-invalid @enderror"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="@error('email') is-invalid @enderror"
                        required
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

                <div class="field">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                    >
                </div>

                <button type="submit" class="button button-solid auth-submit">Registrarse</button>
            </form>

            <div class="auth-links">
                <a class="auth-switch" href="{{ route('login') }}">Ya tengo cuenta</a>
                <a href="{{ url('/') }}">Volver al inicio</a>
            </div>
        </section>

        <aside class="auth-hero">
            <p class="section-label">Alta</p>
            <h1>La entrada al sistema mantiene la misma identidad visual de la home.</h1>
            <p>
                Misma paleta, mismo tono y una jerarquía más humana. Así la página de registro no parece una pantalla aparte.
            </p>

            <ul class="auth-pill-list" aria-label="Accesos rápidos">
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="mailto:hello@example.com">Soporte</a></li>
            </ul>

            <div class="auth-note">
                <strong>¿Solo querías entrar?</strong>
                <p>Si ya tienes acceso, cambia al login en un clic y vuelve a la home cuando quieras.</p>
                <small><a href="{{ route('login') }}">Ir al panel de login</a></small>
            </div>
        </aside>
    </main>
</div>
@endsection