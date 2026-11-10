@extends('layouts.app')

@section('content')
<h3>Catálogo de Mascotas Disponibles</h3>

<form method="GET" action="{{ route('catalog.index') }}" style="margin-bottom: 1.5rem;">
    <label>Filtrar por Especie:</label>
    <select name="especie" style="padding: 0.4rem;">
        <option value="">Todas</option>
        <option value="Perro" {{ request('especie') == 'Perro' ? 'selected' : '' }}>Perro</option>
        <option value="Gato" {{ request('especie') == 'Gato' ? 'selected' : '' }}>Gato</option>
    </select>
    <button type="submit" class="btn btn-secondary">Buscar</button>
</form>

<div class="grid">
    @forelse($mascotas as $mascota)
        <div class="card">
            <h4>{{ $mascota->nombre }}</h4>
            <p><strong>Especie:</strong> {{ $mascota->especie }} | <strong>Raza:</strong> {{ $mascota->raza }}</p>
            <p><strong>Edad:</strong> {{ $mascota->edad }} años</p>
            <p>{{ $mascota->descripcion }}</p>
            <a href="{{ route('catalog.show', $mascota->id) }}" class="btn">Ver Detalles</a>
        </div>
    @empty
        <p>No hay mascotas disponibles en este momento.</p>
    @endforelse
</div>
@endsection