@extends('layouts.app')

@section('content')
<h3>Panel del Adoptante - Mis Solicitudes</h3>

<div class="card">
    <h4>Historial de Solicitudes Enviadas</h4>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Mascota</th>
                <th>Fecha de Solicitud</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->id }}</td>
                    <td>{{ $solicitud->mascota->nombre }} ({{ $solicitud->mascota->especie }})</td>
                    <td>{{ $solicitud->fecha_solicitud }}</td>
                    <td>
                        <strong style="color: red">
                            {{ ucfirst($solicitud->estado) }}
                        </strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Aún no has enviado ninguna solicitud de adopción.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection