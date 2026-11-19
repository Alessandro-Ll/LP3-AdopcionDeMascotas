<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellas Huánuco — Plataforma de Adopción de Mascotas</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2E7D32;
            --primary-hover: #1B5E20;
            --secondary: #1565C0;
            --secondary-hover: #0D47A1;
            --accent: #EF6C00;
            --bg: #F4F6F9;
            --surface: #FFFFFF;
            --text: #212121;
            --text-muted: #616161;
            --border: #E0E4E8;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.1);
            --radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* NAVBAR */
        header {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.9rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            color: var(--primary);
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .brand span {
            background-color: var(--primary);
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 8px;
            font-size: 1rem;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        nav a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        nav a:hover {
            color: var(--primary);
        }

        .btn-logout {
            background: #FFEBEE;
            color: #C62828;
            border: none;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: #FFCDD2;
        }

        /* CONTENEDOR PRINCIPAL */
        .container {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            flex: 1;
        }

        /* TÍTULOS */
        h1, h2, h3, h4 {
            color: var(--text);
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* BOTONES */
        .btn {
            background-color: var(--primary);
            color: white;
            padding: 0.6rem 1.25rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            transition: all 0.2s ease;
        }

        .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--secondary);
        }

        .btn-secondary:hover {
            background-color: var(--secondary-hover);
        }

        .btn-accent {
            background-color: var(--accent);
        }

        .btn-danger {
            background-color: #D32F2F;
        }

        .btn-danger:hover {
            background-color: #B71C1C;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.82rem;
        }

        /* TARJETAS */
        .card {
            background: var(--surface);
            padding: 1.75rem;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
        }

        /* GRILLA DE MASCOTAS */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .pet-card {
            background: var(--surface);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            display: flex;
            flex-direction: column;
        }

        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .pet-card-banner {
            height: 150px;
            background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            position: relative;
        }

        .pet-card-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .pet-card-body {
            padding: 1.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .pet-title {
            font-size: 1.2rem;
            margin-bottom: 0.35rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pet-meta {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 0.8rem;
        }

        .pet-desc {
            font-size: 0.92rem;
            color: #424242;
            margin-bottom: 1.25rem;
            flex: 1;
        }

        /* ETIQUETAS (BADGES) */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.65rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .badge-success { background: #E8F5E9; color: #2E7D32; }
        .badge-warning { background: #FFF3E0; color: #EF6C00; }
        .badge-danger  { background: #FFEBEE; color: #C62828; }
        .badge-info    { background: #E3F2FD; color: #1565C0; }

        /* FORMULARIOS E INPUTS */
        .form-group {
            margin-bottom: 1.15rem;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            background-color: #FAFAFA;
            transition: border-color 0.2s, background-color 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.12);
        }

        .error-text {
            color: #D32F2F;
            font-size: 0.82rem;
            margin-top: 0.25rem;
            display: block;
        }

        /* TABLAS MODERNAS */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.5rem;
        }

        th {
            background-color: #F8F9FA;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.9rem 1rem;
            text-align: left;
            border-bottom: 2px solid var(--border);
        }

        td {
            padding: 0.95rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.92rem;
            vertical-align: middle;
        }

        tr:hover td {
            background-color: #FAFAFA;
        }

        /* ALERTAS */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .alert-success {
            background: #E8F5E9;
            color: #1B5E20;
            border: 1px solid #A5D6A7;
        }

        .alert-error {
            background: #FFEBEE;
            color: #B71C1C;
            border: 1px solid #EF9A9A;
        }

        /* BANNER HERO DEL CATÁLOGO */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, #1B5E20 100%);
            color: white;
            padding: 2.5rem 2rem;
            border-radius: var(--radius);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
        }

        .hero h1 {
            color: white;
            font-size: 1.85rem;
            margin-bottom: 0.5rem;
        }

        .hero p {
            opacity: 0.92;
            max-width: 600px;
            font-size: 1rem;
        }

        .filter-bar {
            background: var(--surface);
            padding: 1rem 1.25rem;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            margin-bottom: 1.75rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            box-shadow: var(--shadow-sm);
        }

        footer {
            text-align: center;
            padding: 1.5rem;
            color: var(--text-muted);
            font-size: 0.85rem;
            border-top: 1px solid var(--border);
            background: var(--surface);
            margin-top: auto;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('catalog.index') }}" class="brand">
            <span>🐾</span> Huellas Huánuco
        </a>
        <nav>
            <a href="{{ route('catalog.index') }}">Explorar Mascotas</a>
            @guest
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="btn btn-sm">Crear Cuenta</a>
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
                    <button type="submit" class="btn-logout">Cerrar Sesión</button>
                </form>
            @endauth
        </nav>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <footer>
        Plataforma de Adopción de Mascotas — Lenguaje de Programación III (UDH 2026)
    </footer>
</body>
</html>