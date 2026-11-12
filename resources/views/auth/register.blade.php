@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 450px; margin: 2rem auto;">
    <h3>Registro de Usuario</h3>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label>Nombre Completo / Nombre del Refugio:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" style="width: 100%; padding: 0.5rem; box-sizing: border-box;" required>
            @error('name') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Correo Electrónico:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 0.5rem; box-sizing: border-box;" required>
            @error('email') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Tipo de Cuenta:</label><br>
            <select name="role" style="width: 100%; padding: 0.5rem;" required>
                <option value="adoptante" {{ old('role') == 'adoptante' ? 'selected' : '' }}>Adoptante (Cliente)</option>
                <option value="refugio" {{ old('role') == 'refugio' ? 'selected' : '' }}>Refugio / Protectora</option>
            </select>
            @error('role') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Teléfono:</label><br>
            <input type="text" name="telefono" value="{{ old('telefono') }}" style="width: 100%; padding: 0.5rem; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Dirección:</label><br>
            <input type="text" name="direccion" value="{{ old('direccion') }}" style="width: 100%; padding: 0.5rem; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Contraseña:</label><br>
            <input type="password" name="password" style="width: 100%; padding: 0.5rem; box-sizing: border-box;" required>
            @error('password') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Confirmar Contraseña:</label><br>
            <input type="password" name="password_confirmation" style="width: 100%; padding: 0.5rem; box-sizing: border-box;" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Registrarse</button>
    </form>
</div>
@endsection