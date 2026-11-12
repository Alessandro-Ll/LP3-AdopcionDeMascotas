@extends('layouts.app')

@section('content')
<h3>Panel del Administrador - Gestión de Solicitudes</h3>

<div class="card">
    <h4>Solicitudes de Adopción Recibidas</h4>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Adoptante</th>
                <th>Mascota</th>
                <th>Observaciones</th>
                <th>Fecha</th>
                <th>Estado Actual</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->id }}</td>
                    <td>{{ $solicitud->adoptante->name }} ({{ $solicitud->adoptante->email }})</td>
                    <td>{{ $solicitud->mascota->nombre }} ({{ $solicitud->mascota->especie }})</td>
                    <td>{{ $solicitud->observaciones }}</td>
                    <td>{{ $solicitud->fecha_solicitud }}</td>
                    <td>
                        <strong style="color: {{ $solicitud->estado == 'aprobada' ? 'green' : ($solicitud->estado == 'rechazada' ? 'red' : 'orange') }};">
                            {{ ucfirst($solicitud->estado) }}
                        </strong>
                    </td>
                    <td>
                        <form action="{{ route('admin.solicitudes.updateStatus', $solicitud->id) }}" method="POST" style="display:flex; gap:5px;">
                            @csrf
                            @method('PATCH')
                            <select name="estado" style="padding:4px;">
                                <option value="pendiente" {{ $solicitud->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="aprobada" {{ $solicitud->estado == 'aprobada' ? 'selected' : '' }}>Aprobar</option>
                                <option value="rechazada" {{ $solicitud->estado == 'rechazada' ? 'selected' : '' }}>Rechazar</option>
                            </select>
                            <button type="submit" class="btn btn-secondary" style="padding:4px 8px;">Guardar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No hay solicitudes registradas aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection