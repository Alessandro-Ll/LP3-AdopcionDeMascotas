@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h2 style="font-size: 1.65rem; color: var(--primary); margin-bottom: 0.25rem;">Panel del Adoptante</h2>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Hola, <strong>{{ Auth::user()->name }}</strong>. Aquí puedes hacer seguimiento a tus solicitudes de adopción.</p>
    </div>
    <a href="{{ route('catalog.index') }}" class="btn">
        🐾 Explorar más Mascotas
    </a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; margin-bottom: 1.75rem;">
    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--secondary); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Solicitudes Enviadas</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: var(--text); margin-top: 0.25rem;">
            {{ $solicitudes->count() }}
        </div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--accent); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">En Revisión</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: var(--accent); margin-top: 0.25rem;">
            {{ $solicitudes->where('estado', 'pendiente')->count() }}
        </div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--primary); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Aprobadas</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: var(--primary); margin-top: 0.25rem;">
            {{ $solicitudes->where('estado', 'aprobada')->count() }}
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="font-size: 1.15rem; margin: 0;">📋 Historial de Solicitudes Enviadas</h3>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mascota</th>
                    <th>Motivación Enviada</th>
                    <th>Fecha de Solicitud</th>
                    <th>Estado</th>
                    <th>Ficha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($solicitudes as $solicitud)
                    <tr>
                        <td><strong>#{{ $solicitud->id }}</strong></td>
                        <td>
                            <div style="font-weight: 600; color: var(--text);">{{ $solicitud->mascota->nombre }}</div>
                            <span class="badge badge-info" style="font-size: 0.7rem;">{{ $solicitud->mascota->especie }} • {{ $solicitud->mascota->raza }}</span>
                        </td>
                        <td style="max-width: 280px; font-size: 0.88rem; color: #424242;">
                            {{ Str::limit($solicitud->observaciones, 80) }}
                        </td>
                        <td style="font-size: 0.85rem; color: var(--text-muted); white-space: nowrap;">
                            {{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            @if($solicitud->estado === 'aprobada')
                                <span class="badge badge-success">✅ Aprobada</span>
                            @elseif($solicitud->estado === 'rechazada')
                                <span class="badge badge-danger">❌ Rechazada</span>
                            @else
                                <span class="badge badge-warning">⏳ Pendiente</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('catalog.show', $solicitud->mascota->id) }}" class="btn btn-secondary btn-sm">Ver Mascota</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem;">
                            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🐶</div>
                            <h4 style="margin-bottom: 0.35rem;">Aún no has enviado ninguna solicitud</h4>
                            <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1rem;">Explora el catálogo y postula para darle un hogar a tu próxima mascota.</p>
                            <a href="{{ route('catalog.index') }}" class="btn">Ir al Catálogo</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection