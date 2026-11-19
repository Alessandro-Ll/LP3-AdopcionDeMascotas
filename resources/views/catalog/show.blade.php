@extends('layouts.app')

@section('content')
<div style="margin-bottom: 1.25rem;">
    <a href="{{ route('catalog.index') }}" style="color: var(--secondary); text-decoration: none; font-weight: 600; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 0.4rem;">
        ← Volver al catálogo de mascotas
    </a>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        
        <div style="background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2.5rem 1.5rem; min-height: 340px; border-right: 1px solid var(--border);">
            @if($mascota->imagen)
                <img src="{{ asset('storage/' . $mascota->imagen) }}" alt="{{ $mascota->nombre }}" style="width: 100%; max-width: 300px; height: 280px; object-fit: cover; border-radius: 12px; box-shadow: var(--shadow-md);">
            @else
                <div style="font-size: 6.5rem; line-height: 1; margin-bottom: 1rem;">
                    {{ $mascota->especie === 'Gato' ? '🐱' : '🐶' }}
                </div>
            @endif

            <div style="margin-top: 1.25rem; display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center;">
                <span class="badge badge-success">{{ ucfirst($mascota->estado) }}</span>
                <span class="badge badge-info">{{ $mascota->especie }}</span>
                <span class="badge badge-warning">{{ $mascota->sexo }}</span>
            </div>
        </div>

        <div style="padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                <h2 style="font-size: 1.85rem; color: var(--primary); margin: 0;">{{ $mascota->nombre }}</h2>
            </div>

            @if($mascota->refugio)
                <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                    🏠 Publicado por: <strong>{{ $mascota->refugio->name }}</strong>
                </p>
            @endif

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; margin-bottom: 1.5rem;">
                <div style="background: #F8F9FA; padding: 0.75rem; border-radius: 10px; border: 1px solid var(--border); text-align: center;">
                    <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Raza</span>
                    <strong style="font-size: 0.95rem;">{{ $mascota->raza }}</strong>
                </div>
                <div style="background: #F8F9FA; padding: 0.75rem; border-radius: 10px; border: 1px solid var(--border); text-align: center;">
                    <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Edad</span>
                    <strong style="font-size: 0.95rem;">{{ $mascota->edad }} {{ $mascota->edad == 1 ? 'año' : 'años' }}</strong>
                </div>
                <div style="background: #F8F9FA; padding: 0.75rem; border-radius: 10px; border: 1px solid var(--border); text-align: center;">
                    <span style="display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Carácter</span>
                    <strong style="font-size: 0.95rem;">{{ $mascota->caracter }}</strong>
                </div>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <h4 style="font-size: 1rem; margin-bottom: 0.35rem;">Sobre {{ $mascota->nombre }}</h4>
                <p style="color: #424242; font-size: 0.95rem;">{{ $mascota->descripcion }}</p>
            </div>

            <div style="background: #FFF8E1; border-left: 4px solid var(--accent); padding: 1rem 1.25rem; border-radius: 8px; margin-bottom: 1.75rem;">
                <h4 style="font-size: 0.92rem; color: #E65100; margin-bottom: 0.25rem;">📋 Requisitos para adoptar</h4>
                <p style="font-size: 0.9rem; color: #4E342E; margin: 0;">{{ $mascota->requisitos }}</p>
            </div>

            <div style="border-top: 1px solid var(--border); padding-top: 1.5rem;">
                @auth
                    @if(Auth::user()->role === 'adoptante')
                        <form action="{{ route('adoptante.solicitar', $mascota->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="observaciones">¿Por qué te gustaría adoptar a {{ $mascota->nombre }}?</label>
                                <textarea id="observaciones" name="observaciones" rows="3" placeholder="Cuéntanos sobre tu hogar, espacio disponible y experiencia con mascotas..." required>{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn" style="width: 100%; padding: 0.8rem; font-size: 1rem;">
                                🐾 Enviar Solicitud de Adopción
                            </button>
                        </form>
                    @else
                        <div class="alert" style="background: #E3F2FD; color: #0D47A1; border: 1px solid #90CAF9; margin-bottom: 0;">
                            ℹ️ Has iniciado sesión como <strong>{{ ucfirst(Auth::user()->role) }}</strong>. Solo las cuentas de tipo Adoptante pueden enviar solicitudes.
                        </div>
                    @endif
                @else
                    <div style="background: #F8F9FA; padding: 1.25rem; border-radius: 10px; border: 1px solid var(--border); text-align: center;">
                        <p style="margin-bottom: 0.85rem; color: var(--text-muted); font-size: 0.95rem;">
                            ¿Quieres darle un hogar a <strong>{{ $mascota->nombre }}</strong>? Inicia sesión para postular.
                        </p>
                        <div style="display: flex; gap: 0.75rem; justify-content: center;">
                            <a href="{{ route('login') }}" class="btn">Iniciar Sesión</a>
                            <a href="{{ route('register') }}" class="btn btn-secondary">Crear Cuenta</a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>

    </div>
</div>
@endsection