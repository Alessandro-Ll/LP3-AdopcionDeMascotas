@extends('layouts.app')

@section('content')
<div class="card">
    <h2>{{ $mascota->nombre }}</h2>
    <p><strong>Especie:</strong> {{ $mascota->especie }}</p>
    <p><strong>Raza:</strong> {{ $mascota->raza }}</p>
    <p><strong>Edad:</strong> {{ $mascota->edad }} años</p>
    <p><strong>Carácter:</strong> {{ $mascota->caracter }}</p>
    <p><strong>Descripción:</strong> {{ $mascota->descripcion }}</p>
    <p><strong>Requisitos de Adopción:</strong> {{ $mascota->requisitos }}</p>
    <hr>
    @auth
        @if(Auth::user()->role === 'adoptante')
            <form action="{{ route('adoptante.solicitar', $mascota->id) }}" method="POST">
                @csrf
                <div style="margin-bottom: 1rem;">
                    <label>¿Por qué te gustaría adoptar a {{ $mascota->nombre }}?</label><br>
                    <textarea name="observaciones" rows="3" style="width: 100%;" required></textarea>
                </div>
                <button type="submit" class="btn">Enviar Solicitud de Adopción</button>
            </form>
        @else
            <p><em>Inicia sesión como Adoptante para enviar una solicitud.</em></p>
        @endif
    @else
        <p><a href="{{ route('login') }}">Inicia sesión</a> para enviar una solicitud de adopción.</p>
    @endauth
</div>
@endsection