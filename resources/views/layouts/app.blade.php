<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Adopción de Mascotas</title>
    <style>
        :root {
            --primary: #2E7D32;
            --secondary: #1565C0;
            --accent: #EF6C00;
            --bg: #F8F9FA;
            --text: #212121;
        }
        body { font-family: sans-serif; background-color: var(--bg); color: var(--text); margin: 0; padding: 0; }
        header { background-color: var(--primary); color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        header a { color: white; text-decoration: none; margin-left: 1rem; font-weight: bold; }
        .container { padding: 2rem; max-width: 1100px; margin: 0 auto; }
        .btn { background-color: var(--primary); color: white; padding: 0.5rem 1rem; border: none; border-radius: 4px; text-decoration: none; cursor: pointer; display: inline-block; }
        .btn-secondary { background-color: var(--secondary); }
        .card { background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 1rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <header>
        <h2>Adopción de Mascotas</h2>
        <nav>
            <a href="{{ route('catalog.index') }}">Catálogo</a>
            @guest
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endguest
            @auth
                @if(Auth::user()->role === 'adoptante')
                    <a href="{{ route('adoptante.dashboard') }}">Mis Solicitudes</a>
                @elseif(Auth::user()->role === 'refugio')
                    <a href="{{ route('refugio.dashboard') }}">Panel Refugio</a>
                @elseif(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Panel Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:white; font-weight:bold; cursor:pointer; margin-left:1rem;">Cerrar Sesión</button>
                </form>
            @endauth
        </nav>
    </header>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>