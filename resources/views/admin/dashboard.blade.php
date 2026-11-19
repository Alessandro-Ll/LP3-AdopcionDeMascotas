@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h2 style="font-size: 1.65rem; color: var(--primary); margin-bottom: 0.25rem;">Panel del Administrador</h2>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Supervisión y aprobación de solicitudes de adopción recibidas en la plataforma.</p>
    </div>
    <span class="badge badge-info" style="font-size: 0.82rem; padding: 0.4rem 0.9rem;">
        🛡️ Rol: Administrador
    </span>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.75rem;">
    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--secondary); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Total Solicitudes</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: var(--text); margin-top: 0.25rem;">
            {{ $solicitudes->count() }}
        </div>
    </div>

    <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--accent); padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Pendientes</span>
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

    <div class="card" style="margin-bottom: 0; border-left: 4px solid #D32F2F; padding: 1.25rem;">
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Rechazadas</span>
        <div style="font-size: 1.85rem; font-weight: 700; color: #D32F2F; margin-top: 0.25rem;">
            {{ $solicitudes->where('estado', 'rechazada')->count() }}
        </div>
    </div>
</div>


<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="font-size: 1.15rem; margin: 0;">📋 Solicitudes de Adopción Recibidas</h3>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Adoptante</th>
                    <th>Mascota</th>
                    <th>Motivación / Observaciones</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Gestionar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($solicitudes as $solicitud)
                    <tr>
                        <td><strong>#{{ $solicitud->id }}</strong></td>
                        <td>
                            <div style="font-weight: 600; color: var(--text);">{{ $solicitud->adoptante->name }}</div>
                            <div style="font-size: 0.82rem; color: var(--text-muted);">{{ $solicitud->adoptante->email }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $solicitud->mascota->nombre }}</div>
                            <span class="badge badge-info" style="font-size: 0.7rem;">{{ $solicitud->mascota->especie }}</span>
                        </td>
                        <td style="max-width: 260px; font-size: 0.88rem; color: #424242;">
                            {{ Str::limit($solicitud->observaciones, 85) }}
                        </td>
                        <td style="font-size: 0.85rem; color: var(--text-muted); white-space: nowrap;">
                            {{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            @if($solicitud->estado === 'aprobada')
                                <span class="badge badge-success">Aprobada</span>
                            @elseif($solicitud->estado === 'rechazada')
                                <span class="badge badge-danger">Rechazada</span>
                            @else
                                <span class="badge badge-warning">Pendiente</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.solicitudes.updateStatus', $solicitud->id) }}" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                                @csrf
                                @method('PATCH')
                                <select name="estado" style="padding: 0.4rem 0.6rem; font-size: 0.85rem; min-width: 115px;">
                                    <option value="pendiente" {{ $solicitud->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="aprobada" {{ $solicitud->estado == 'aprobada' ? 'selected' : '' }}>Aprobar</option>
                                    <option value="rechazada" {{ $solicitud->estado == 'rechazada' ? 'selected' : '' }}>Rechazar</option>
                                </select>
                                <button type="submit" class="btn btn-secondary btn-sm">Guardar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">
                            No hay solicitudes de adopción registradas en el sistema todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection