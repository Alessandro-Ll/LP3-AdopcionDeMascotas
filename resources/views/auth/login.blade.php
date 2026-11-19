@extends('layouts.app')

@section('content')
<style>
    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 1rem 0;
    }

    .auth-card {
        width: 100%;
        max-width: 900px;
        background: var(--surface);
        border-radius: 16px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .auth-brand {
        background: linear-gradient(160deg, var(--primary) 0%, var(--primary-hover) 100%);
        color: #FFFFFF;
        padding: 2.75rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .circle-1 {
        position: absolute;
        right: -60px;
        top: -60px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
    }

    .circle-2 {
        position: absolute;
        left: -40px;
        bottom: -40px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.12);
    }

    .brand-content {
        position: relative;
        z-index: 2;
    }

    .brand-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.15);
        padding: 0.4rem 0.85rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 1.5rem;
    }

    .auth-brand h2 {
        color: #FFFFFF;
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 0.9rem;
    }

    .auth-brand p {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.6;
    }

    .feature-list {
        list-style: none;
        position: relative;
        z-index: 2;
        margin-top: 2rem;
    }

    .feature-list li {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        font-size: 0.85rem;
        margin-bottom: 0.8rem;
        font-weight: 500;
    }

    .check-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #FFFFFF;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .auth-form-side {
        padding: 2.75rem 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper input {
        padding-right: 2.75rem;
    }

    .toggle-btn {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        background: none;
        border: none;
        padding: 0 0.85rem;
        color: #94A3B8;
        cursor: pointer;
        display: flex;
        align-items: center;
        transition: color 0.2s;
    }

    .toggle-btn:hover {
        color: var(--primary);
    }

    .hidden {
        display: none;
    }

    .spinner {
        width: 17px;
        height: 17px;
        border: 2.5px solid rgba(255, 255, 255, 0.3);
        border-top-color: #FFFFFF;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .auth-card {
            grid-template-columns: 1fr;
        }
        .auth-brand {
            display: none;
        }
        .auth-form-side {
            padding: 2rem 1.5rem;
        }
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        {{-- Panel izquierdo: Branding --}}
        <div class="auth-brand">
            <div class="circle-1"></div>
            <div class="circle-2"></div>

            <div class="brand-content">
                <div class="brand-badge">🐾 Huellas Huánuco</div>
                <h2>Adopción responsable,<br>en un solo lugar.</h2>
                <p>
                    Conectamos refugios y protectoras de animales con familias responsables listas para brindar un hogar lleno de amor.
                </p>
            </div>

            <ul class="feature-list">
                <li>
                    <span class="check-icon">✓</span>
                    Catálogo actualizado de mascotas disponibles
                </li>
                <li>
                    <span class="check-icon">✓</span>
                    Seguimiento en tiempo real de tus solicitudes
                </li>
                <li>
                    <span class="check-icon">✓</span>
                    Gestión transparente para refugios locales
                </li>
            </ul>
        </div>

        {{-- Panel derecho: Formulario --}}
        <div class="auth-form-side">
            <h2 style="font-size: 1.5rem; margin-bottom: 0.25rem;">Bienvenido de nuevo</h2>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                Ingresa tus credenciales para acceder a tu panel.
            </p>

            @if ($errors->any())
                <div class="alert alert-error" style="padding: 0.75rem 1rem; font-size: 0.85rem;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="ejemplo@adopciones.com">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrapper">
                        <input id="password" type="password" name="password" required placeholder="••••••••">
                        <button type="button" id="togglePassword" class="toggle-btn" aria-label="Mostrar contraseña" tabindex="-1">
                            <svg id="eyeOpen" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg id="eyeClosed" class="hidden" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.85rem; margin-bottom: 1.35rem;">
                    <label style="display: flex; align-items: center; gap: 0.45rem; color: var(--text-muted); font-weight: 500; cursor: pointer; margin: 0;">
                        <input type="checkbox" name="remember" style="accent-color: var(--primary); width: 15px; height: 15px;">
                        Recordarme
                    </label>
                </div>

                <button type="submit" id="loginButton" class="btn" style="width: 100%; padding: 0.8rem; font-size: 0.95rem;">
                    <span id="loginSpinner" class="spinner hidden"></span>
                    <span id="loginButtonText">Iniciar Sesión</span>
                </button>
            </form>

            <p style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
                ¿Aún no tienes una cuenta?<br>
                <a href="{{ route('register') }}" style="color: var(--secondary); font-weight: 700; text-decoration: none;">Regístrate aquí gratis</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', function () {
        const button = document.getElementById('loginButton');
        const spinner = document.getElementById('loginSpinner');
        const text = document.getElementById('loginButtonText');

        if (button.disabled) return;
        button.disabled = true;
        spinner.classList.remove('hidden');
        text.textContent = 'Ingresando...';
    });

    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        eyeOpen.classList.toggle('hidden', isHidden);
        eyeClosed.classList.toggle('hidden', !isHidden);
    });
</script>
@endsection