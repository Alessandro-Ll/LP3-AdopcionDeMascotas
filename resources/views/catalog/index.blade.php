@extends('layouts.app')

@section('content')
<div class="hero">
    <h1>Encuentra a tu nuevo mejor amigo</h1>
    <p>Conecta con refugios locales en Huánuco y dale una segunda oportunidad a una mascota que busca un hogar responsable.</p>
</div>

<form method="GET" action="{{ route('catalog.index') }}" class="filter-bar">
    <div style="display:flex; align-items:center; gap:0.6rem; flex:1; min-width:220px;">
        <label style="margin:0; white-space:nowrap;">Filtrar por Especie:</label>
        <select name="especie" style="max-width:220px;">
            <option value="">Todas las especies</option>
            <option value="Perro" {{ request('especie') == 'Perro' ? 'selected' : '' }}>🐶 Perros</option>
            <option value="Gato" {{ request('especie') == 'Gato' ? 'selected' : '' }}>🐱 Gatos</option>
            <option value="Otro" {{ request('especie') == 'Otro' ? 'selected' : '' }}>🐾 Otros</option>
        </select>
    </div>
    <button type="submit" class="btn btn-secondary">Aplicar Filtro</button>
    @if(request('especie'))
        <a href="{{ route('catalog.index') }}" class="btn" style="background:#757575;">Limpiar</a>
    @endif
</form>

<div class="grid">
    @forelse($mascotas as $mascota)
        <div class="pet-card">
            <div class="pet-card-banner">
                @if($mascota->imagen)
                    <img src="{{ asset('storage/' . $mascota->imagen) }}" alt="{{ $mascota->nombre }}">
                @else
                    {{ $mascota->especie === 'Gato' ? '🐱' : '🐶' }}
                @endif
            </div>
            <div class="pet-card-body">
                <div class="pet-title">
                    <strong>{{ $mascota->nombre }}</strong>
                    <span class="badge badge-success">{{ $mascota->especie }}</span>
                </div>
                <div class="pet-meta">
                    {{ $mascota->raza }} • {{ $mascota->edad }} {{ $mascota->edad == 1 ? 'año' : 'años' }} • {{ $mascota->sexo }}
                </div>
                <p class="pet-desc">{{ Str::limit($mascota->descripcion, 95) }}</p>
                <a href="{{ route('catalog.show', $mascota->id) }}" class="btn" style="width:100%;">Conocer y Adoptar</a>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align:center; padding:3rem;">
            <h4>No hay mascotas disponibles con ese filtro</h4>
            <p style="color:var(--text-muted); margin-top:0.5rem;">Intenta seleccionando otra especie o vuelve más tarde.</p>
        </div>
    @endforelse
</div>
@endsection