@extends('layouts.app')

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
    <div style="margin-bottom: 1.25rem;">
        <a href="{{ route('refugio.dashboard') }}" style="color: var(--secondary); text-decoration: none; font-weight: 600; font-size: 0.95rem;">
            ← Volver al Panel del Refugio
        </a>
    </div>

    <div class="card">
        <div style="border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="font-size: 1.45rem; color: var(--primary); margin-bottom: 0.2rem;">Editar Mascota: {{ $mascota->nombre }}</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Actualiza la ficha o el estado de adopción de la mascota.</p>
            </div>
            <span class="badge badge-info">ID #{{ $mascota->id }}</span>
        </div>

        <form action="{{ route('refugio.mascotas.update', $mascota->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="nombre">Nombre de la mascota *</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $mascota->nombre) }}" required>
                    @error('nombre') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="estado">Estado Actual *</label>
                    <select id="estado" name="estado" required>
                        <option value="disponible" {{ old('estado', $mascota->estado) == 'disponible' ? 'selected' : '' }}>✅ Disponible</option>
                        <option value="en_proceso" {{ old('estado', $mascota->estado) == 'en_proceso' ? 'selected' : '' }}>⏳ En Proceso</option>
                        <option value="adoptado" {{ old('estado', $mascota->estado) == 'adoptado' ? 'selected' : '' }}>💙 Adoptado</option>
                    </select>
                    @error('estado') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="especie">Especie *</label>
                    <select id="especie" name="especie" required>
                        <option value="Perro" {{ old('especie', $mascota->especie) == 'Perro' ? 'selected' : '' }}>🐶 Perro</option>
                        <option value="Gato" {{ old('especie', $mascota->especie) == 'Gato' ? 'selected' : '' }}>🐱 Gato</option>
                        <option value="Otro" {{ old('especie', $mascota->especie) == 'Otro' ? 'selected' : '' }}>🐾 Otro</option>
                    </select>
                    @error('especie') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="raza">Raza *</label>
                    <input type="text" id="raza" name="raza" value="{{ old('raza', $mascota->raza) }}" required>
                    @error('raza') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="edad">Edad (años) *</label>
                    <input type="number" id="edad" name="edad" value="{{ old('edad', $mascota->edad) }}" min="0" max="30" required>
                    @error('edad') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="sexo">Sexo *</label>
                    <select id="sexo" name="sexo" required>
                        <option value="Macho" {{ old('sexo', $mascota->sexo) == 'Macho' ? 'selected' : '' }}>Macho</option>
                        <option value="Hembra" {{ old('sexo', $mascota->sexo) == 'Hembra' ? 'selected' : '' }}>Hembra</option>
                    </select>
                    @error('sexo') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="caracter">Carácter / Temperamento *</label>
                    <input type="text" id="caracter" name="caracter" value="{{ old('caracter', $mascota->caracter) }}" required>
                    @error('caracter') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="descripcion">Historia y Descripción *</label>
                <textarea id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion', $mascota->descripcion) }}</textarea>
                @error('descripcion') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="requisitos">Requisitos de Adopción *</label>
                <textarea id="requisitos" name="requisitos" rows="2" required>{{ old('requisitos', $mascota->requisitos) }}</textarea>
                @error('requisitos') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; border-top: 1px solid var(--border); padding-top: 1.25rem; margin-top: 1.5rem;">
                <a href="{{ route('refugio.dashboard') }}" class="btn" style="background: #757575;">Cancelar</a>
                <button type="submit" class="btn btn-secondary">💾 Actualizar Mascota</button>
            </div>
        </form>
    </div>
</div>
@endsection