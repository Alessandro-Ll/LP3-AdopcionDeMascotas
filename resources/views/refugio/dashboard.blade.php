@extends('layouts.app')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center;">
    <h3>Panel del Refugio - Mis Mascotas Registradas</h3>
    <a href="{{ route('refugio.mascotas.create') }}" class="btn">+ Registrar Nueva Mascota</a>
</div>

<div class="card" style="margin-top: 1rem;">
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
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
                    <td>{{ $mascota->nombre }}</td>
                    <td>{{ $mascota->especie }} - {{ $mascota->raza }}</td>
                    <td>{{ $mascota->edad }} años</td>
                    <td>{{ $mascota->sexo }}</td>
                    <td>
                        <strong style="color: {{ $mascota->estado == 'disponible' ? 'green' : ($mascota->estado == 'adoptado' ? 'blue' : 'orange') }};">
                            {{ ucfirst($mascota->estado) }}
                        </strong>
                    </td>
                    <td>
                        <a href="{{ route('refugio.mascotas.edit', $mascota->id) }}" class="btn btn-secondary" style="padding:4px 8px;">Editar</a>
                        <form action="{{ route('refugio.mascotas.destroy', $mascota->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background:#c62828; padding:4px 8px;" onclick="return confirm('¿Seguro que deseas eliminar esta mascota?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No has registrado ninguna mascota todavía.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection