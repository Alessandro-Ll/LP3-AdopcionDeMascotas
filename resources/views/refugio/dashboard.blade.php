@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h2 style="font-size: 1.65rem; color: var(--primary); margin-bottom: 0.25rem;">Panel del Refugio</h2>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Gestiona las mascotas publicadas por <strong>{{ Auth::user()->name }}</strong>.</p>
    </div>
    <a href="{{ route('refugio.mascotas.create') }}" class="btn">
        + Registrar Nueva Mascota
    </a>
</div>

{{-- TARJETAS DE RESUMEN DEL REFUGIO --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.75rem;">
    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--secondary); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Total Publicadas</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: var(--text); margin-top: 0.25rem;">
            {{ $mascotas->count() }}
        </div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--primary); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Disponibles</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: var(--primary); margin-top: 0.25rem;">
            {{ $mascotas->where('estado', 'disponible')->count() }}
        </div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--accent); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">En Proceso</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
            {{ $mascotas->where('estado', 'en_proceso')->count() }}
        </div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid #0288D1; padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Adoptadas</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: #0288D1; margin-top: 0.25rem;">
            {{ $mascotas->where('estado', 'adoptado')->count() }}
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="font-size: 1.15rem; margin: 0;">🐾 Mis Mascotas Registradas</h3>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Mascota</th>
                    <th>Especie / Raza</th>
                    <th>Edad</th>
                    <th>Sexo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mascotas as $mascota)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.65rem;">
                                <span style="font-size: 1.4rem;">{{ $mascota->especie === 'Gato' ? '🐱' : '🐶' }}</span>
                                <div>
                                    <div style="font-weight: 600; color: var(--text);">{{ $mascota->nombre }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ Str::limit($mascota->caracter, 30) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-info" style="font-size: 0.72rem;">{{ $mascota->especie }}</span>
                            <span style="font-size: 0.88rem; color: #424242; margin-left: 0.3rem;">{{ $mascota->raza }}</span>
                        </td>
                        <td>{{ $mascota->edad }} {{ $mascota->edad == 1 ? 'año' : 'años' }}</td>
                        <td>{{ $mascota->sexo }}</td>
                        <td>
                            @if($mascota->estado === 'disponible')
                                <span class="badge badge-success">Disponible</span>
                            @elseif($mascota->estado === 'adoptado')
                                <span class="badge badge-info">Adoptado</span>
                            @else
                                <span class="badge badge-warning">En Proceso</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.45rem;">
                                <a href="{{ route('refugio.mascotas.edit', $mascota->id) }}" class="btn btn-secondary btn-sm">Editar</a>
                                <form action="{{ route('refugio.mascotas.destroy', $mascota->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar a {{ $mascota->nombre }}?')">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem;">
                            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🏠</div>
                            <h4 style="margin-bottom: 0.35rem;">Aún no has registrado mascotas</h4>
                            <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1rem;">Publica una mascota para que los adoptantes puedan verla en el catálogo.</p>
                            <a href="{{ route('refugio.mascotas.create') }}" class="btn">+ Registrar Primera Mascota</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection