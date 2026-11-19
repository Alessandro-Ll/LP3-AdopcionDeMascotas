@extends('layouts.app')

@section('content')
<style>
    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0.5rem 0;
    }

    .auth-card {
        width: 100%;
        max-width: 960px;
        background: var(--surface);
        border-radius: 16px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        display: grid;
        grid-template-columns: 0.85fr 1.15fr;
    }

    .auth-brand {
        background: linear-gradient(160deg, var(--primary) 0%, var(--primary-hover) 100%);
        color: #FFFFFF;
        padding: 2.75rem 2.25rem;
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
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
    }

    .circle-2 {
        position: absolute;
        left: -40px;
        bottom: -40px;
        width: 170px;
        height: 170px;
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
        font-size: 1.7rem;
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
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #FFFFFF;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .auth-form-side {
        padding: 2.25rem 2.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.85rem;
    }

    @media (max-width: 768px) {
        .auth-card {
            grid-template-columns: 1fr;
        }
        .auth-brand {
            display: none;
        }
        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
        .auth-form-side {
            padding: 1.75rem 1.25rem;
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
                <h2>Únete a nuestra<br>comunidad.</h2>
                <p>
                    Regístrate como adoptante para postular a una mascota o como refugio para publicar animales en busca de hogar.
                </p>
            </div>

            <ul class="feature-list">
                <li>
                    <span class="check-icon">✓</span>
                    Registro rápido y gratuito
                </li>
                <li>
                    <span class="check-icon">✓</span>
                    Perfiles diferenciados para Adoptante y Refugio
                </li>
                <li>
                    <span class="check-icon">✓</span>
                    Conexión directa y segura
                </li>
            </ul>
        </div>

        {{-- Panel derecho: Formulario --}}
        <div class="auth-form-side">
            <h2 style="font-size: 1.45rem; margin-bottom: 0.2rem;">Crear una cuenta</h2>
            <p style="font-size: 0.86rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                Completa tus datos para empezar a usar la plataforma.
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nombre Completo / Refugio *</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Ej. Juan Pérez">
                        @error('name') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="role">Tipo de Cuenta *</label>
                        <select id="role" name="role" required>
                            <option value="adoptante" {{ old('role') == 'adoptante' ? 'selected' : '' }}>Adoptante (Cliente)</option>
                            <option value="refugio" {{ old('role') == 'refugio' ? 'selected' : '' }}>Refugio / Protectora</option>
                        </select>
                        @error('role') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="correo@ejemplo.com">
                    @error('email') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono">Teléfono / WhatsApp</label>
                        <input id="telefono" type="text" name="telefono" value="{{ old('telefono') }}" placeholder="999 888 777">
                    </div>

                    <div class="form-group">
                        <label for="direccion">Dirección / Distrito</label>
                        <input id="direccion" type="text" name="direccion" value="{{ old('direccion') }}" placeholder="Ej. Amarilis, Huánuco">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Contraseña *</label>
                        <input id="password" type="password" name="password" required placeholder="Mínimo 8 caracteres">
                        @error('password') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirmar Contraseña *</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Repite tu contraseña">
                    </div>
                </div>

                <button type="submit" class="btn" style="width: 100%; padding: 0.78rem; font-size: 0.95rem; margin-top: 0.4rem;">
                    Crear Cuenta
                </button>
            </form>

            <p style="margin-top: 1.15rem; text-align: center; font-size: 0.84rem; color: var(--text-muted);">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}" style="color: var(--secondary); font-weight: 700; text-decoration: none;">Inicia sesión aquí</a>
            </p>
        </div>
    </div>
</div>
@endsection