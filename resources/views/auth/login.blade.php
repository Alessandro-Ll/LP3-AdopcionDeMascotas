@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 400px; margin: 2rem auto;">
    <h3>Iniciar Sesión</h3>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label>Correo Electrónico:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 0.5rem; box-sizing: border-box;" required>
            @error('email') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Contraseña:</label><br>
            <input type="password" name="password" style="width: 100%; padding: 0.5rem; box-sizing: border-box;" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Ingresar</button>
    </form>
</div>
@endsection