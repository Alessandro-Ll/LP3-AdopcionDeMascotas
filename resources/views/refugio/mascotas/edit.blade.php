@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3>Editar Mascota: {{ $mascota->nombre }}</h3>
    <form action="{{ route('refugio.mascotas.update', $mascota->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 1rem;">
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="{{ old('nombre', $mascota->nombre) }}" style="width: 100%; padding: 0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Especie:</label><br>
            <select name="especie" style="width: 100%; padding: 0.5rem;" required>
                <option value="Perro" {{ $mascota->especie == 'Perro' ? 'selected' : '' }}>Perro</option>
                <option value="Gato" {{ $mascota->especie == 'Gato' ? 'selected' : '' }}>Gato</option>
                <option value="Otro" {{ $mascota->especie == 'Otro' ? 'selected' : '' }}>Otro</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Raza:</label><br>
            <input type="text" name="raza" value="{{ old('raza', $mascota->raza) }}" style="width: 100%; padding: 0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Edad (años):</label><br>
            <input type="number" name="edad" value="{{ old('edad', $mascota->edad) }}" min="0" style="width: 100%; padding: 0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Sexo:</label><br>
            <select name="sexo" style="width: 100%; padding: 0.5rem;" required>
                <option value="Macho" {{ $mascota->sexo == 'Macho' ? 'selected' : '' }}>Macho</option>
                <option value="Hembra" {{ $mascota->sexo == 'Hembra' ? 'selected' : '' }}>Hembra</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Estado:</label><br>
            <select name="estado" style="width: 100%; padding: 0.5rem;" required>
                <option value="disponible" {{ $mascota->estado == 'disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="en_proceso" {{ $mascota->estado == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                <option value="adoptado" {{ $mascota->estado == 'adoptado' ? 'selected' : '' }}>Adoptado</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Carácter:</label><br>
            <input type="text" name="caracter" value="{{ old('caracter', $mascota->caracter) }}" style="width: 100%; padding: 0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Descripción:</label><br>
            <textarea name="descripcion" rows="3" style="width: 100%; padding: 0.5rem;" required>{{ old('descripcion', $mascota->descripcion) }}</textarea>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Requisitos de Adopción:</label><br>
            <textarea name="requisitos" rows="2" style="width: 100%; padding: 0.5rem;" required>{{ old('requisitos', $mascota->requisitos) }}</textarea>
        </div>
        <button type="submit" class="btn">Actualizar Mascota</button>
        <a href="{{ route('refugio.dashboard') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection