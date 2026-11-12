@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3>Registrar Nueva Mascota</h3>
    <form action="{{ route('refugio.mascotas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="{{ old('nombre') }}" style="width: 100%; padding: 0.5rem;" required>
            @error('nombre') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Especie:</label><br>
            <select name="especie" style="width: 100%; padding: 0.5rem;" required>
                <option value="Perro">Perro</option>
                <option value="Gato">Gato</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Raza:</label><br>
            <input type="text" name="raza" value="{{ old('raza') }}" style="width: 100%; padding: 0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Edad (años):</label><br>
            <input type="number" name="edad" value="{{ old('edad', 1) }}" min="0" style="width: 100%; padding: 0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Sexo:</label><br>
            <select name="sexo" style="width: 100%; padding: 0.5rem;" required>
                <option value="Macho">Macho</option>
                <option value="Hembra">Hembra</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Carácter:</label><br>
            <input type="text" name="caracter" value="{{ old('caracter') }}" style="width: 100%; padding: 0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Descripción:</label><br>
            <textarea name="descripcion" rows="3" style="width: 100%; padding: 0.5rem;" required>{{ old('descripcion') }}</textarea>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Requisitos de Adopción:</label><br>
            <textarea name="requisitos" rows="2" style="width: 100%; padding: 0.5rem;" required>{{ old('requisitos') }}</textarea>
        </div>
        <button type="submit" class="btn">Guardar Mascota</button>
        <a href="{{ route('refugio.dashboard') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection