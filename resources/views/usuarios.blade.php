<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tripulantes | Estelar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #090a0f;
            --bg-deep-blue: #1b2735;
            --purple-neon: #bd00ff;
            --blue-neon: #00e1ff;
            --white: #ffffff;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: radial-gradient(ellipse at bottom, var(--bg-deep-blue) 0%, var(--bg-dark) 100%);
            min-height: 100vh;
            color: var(--white);
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
        }

        h2 {
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 4px;
            text-align: center;
            margin-bottom: 30px;
            background: linear-gradient(to right, var(--blue-neon), var(--purple-neon));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- Estilo de la Tabla Glassmorphism --- */
        .table-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            overflow-x: auto; /* Para que sea responsivo */
        }

        .table {
            color: var(--white);
            margin-bottom: 0;
            vertical-align: middle;
        }

        /* Encabezado */
        .table thead th {
            border-bottom: 2px solid var(--blue-neon);
            color: var(--blue-neon);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 15px;
            background: transparent;
        }

        /* Celdas */
        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid rgba(244, 241, 241, 0.05);
            background: transparent;
            color: var(--white);
            font-size: 0.9rem;
        }

        /* Efecto Hover en las filas */
        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(0, 225, 255, 0.05);
            box-shadow: inset 0 0 15px rgba(0, 225, 255, 0.05);
            transform: scale(1.01);
        }

        /* Estilo para el ID (resaltado) */
        .id-badge {
            color: var(--purple-neon);
            font-weight: 900;
        }

        /* Botón Volver (estilo cápsula) */
        .btn-back {
            text-decoration: none;
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            text-transform: uppercase;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            border-color: var(--blue-neon);
            color: var(--blue-neon);
            background: rgba(0, 225, 255, 0.05);
        }

        /* --- Estilo del Buscador --- */
        .search-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(0, 225, 255, 0.2);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 30px;
            display: flex;
            gap: 10px;
        }

        .search-input {
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: var(--white) !important;
            border-radius: 10px;
            flex-grow: 1;
        }

        .btn-filter {
            background: transparent;
            color: var(--blue-neon);
            border: 1px solid var(--blue-neon);
            padding: 0 25px;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .btn-filter:hover {
            background: var(--blue-neon);
            color: var(--bg-dark);
            box-shadow: 0 0 15px var(--blue-neon);
        }
    </style>
</head>
<body>

<div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('index') }}" class="btn-back">
                <span>←</span> Volver al Registro
            </a>
                        
            @if($query)
                <a href="{{ route('mostrar') }}" class="btn-back" style="border-color: var(--purple-neon); color: var(--purple-neon);">
                    ✕ Limpiar Búsqueda
                </a>
            @endif
        </div>

    <h2>Base de Datos de Usuarios</h2>

    <form action="{{ route('mostrar') }}" method="GET" class="search-box">
        <input type="text" 
               name="buscar" 
               class="form-control search-input" 
               placeholder="🔍 Escanear por nombre, apellido o correo..." 
               value="{{ $query ?? '' }}">
        <button type="submit" class="btn-filter">Filtrar</button>
    </form>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Correo Electrónico</th>
                        <th>Edad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $usuario)
                    <tr>
                        <td class="id-badge">#{{ $usuario->id }}</td>
                        <td>{{ $usuario->nombre }}</td>
                        <td>{{ $usuario->apellidos }}</td>
                        <td style="color: var(--blue-neon)">{{ $usuario->correo }}</td>
                        <td>{{ $usuario->edad }} años</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
</div>   
</body>
</html>