<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Estelar | Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;900&display=swap" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        :root {
            --bg-dark: #090a0f;
            --bg-deep-blue: #1b2735;
            --purple-neon: #bd00ff;
            --blue-neon: #00e1ff;
            --error-neon: #ff0055;
            --success-neon: #00ff88;
            --white: #ffffff;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: radial-gradient(ellipse at bottom, var(--bg-deep-blue) 0%, var(--bg-dark) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: var(--white);
        }

        /* --- Tarjeta Glassmorphism --- */
        .form-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        .form-card h2 {
            font-weight: 900;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 2rem;
            background: linear-gradient(to right, var(--blue-neon), var(--purple-neon));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--blue-neon);
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }

        /* --- Inputs Oscuros --- */
        .form-control {
            background: rgba(0, 0, 0, 0.4) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: var(--white) !important;
            border-radius: 10px;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.6) !important;
            border-color: var(--purple-neon) !important;
            box-shadow: 0 0 15px rgba(189, 0, 255, 0.3) !important;
            outline: none;
        }

        /* --- Mensajes de Error (Laravel + JS) --- */
        .txt-error {
            color: var(--error-neon);
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 5px;
            min-height: 18px;
            display: block;
        }

        /* --- Botón de Envío --- */
        .btn-submit {
            background: transparent;
            color: var(--white);
            border: 2px solid var(--purple-neon);
            width: 100%;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 0 10px rgba(189, 0, 255, 0.2);
        }

        .btn-submit:hover {
            background: var(--purple-neon);
            box-shadow: 0 0 30px rgba(189, 0, 255, 0.6);
            transform: translateY(-2px);
        }

        /* Contenedor principal (se mantiene igual) */
        .content-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            width: 100%;
            max-width: 500px; /* El botón ahora respetará este ancho máximo */
        }

        /* ESTILOS DEL BOTÓN ACTUALIZADOS */
        .btn-usuarios {
            text-decoration: none;
            color: var(--blue-neon);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 2px;
            padding: 12px 30px;
            border: 2px solid var(--blue-neon);
            border-radius: 50px;
            background: rgba(0, 225, 255, 0.05);
            transition: all 0.4s ease;
            box-shadow: 0 0 15px rgba(0, 225, 255, 0.1);
            gap: 10px;

            /* --- CAMBIOS CLAVE AQUÍ --- */
            display: flex;           /* Cambiado de inline-flex a flex */
            width: 100%;             /* Fuerza a ocupar todo el ancho del padre */
            justify-content: center; /* Centra el texto y el icono horizontalmente */
            align-items: center;     /* Centra verticalmente */
        }

        .btn-usuarios:hover {
            background: var(--blue-neon);
            color: var(--bg-dark);
            box-shadow: 0 0 30px var(--blue-neon);
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
<div class="form-card">
    <h2>Misión Registro</h2>

        <div class="text-end mb-4 w-100" style="max-width: 500px;">
        <a href="{{ route('mostrar') }}" class="btn-usuarios">
            <span class="icon">🚀</span> Usuarios
        </a>
    </div>

    <form action="{{ route('guardar') }}" method="POST" id="spaceForm">
        
        @csrf<div class="mb-3">
            <label class="form-label">Nombre</label>
            <input id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}">
            <label class="txt-error" id="txt-nombre">
                @error('nombre') {{ $message }} @enderror
            </label>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellidos</label>
            <input id="apellidos" name="apellidos" class="form-control" value="{{ old('apellidos') }}">
            <label class="txt-error" id="txt-apellidos">
                @error('apellidos') {{ $message }} @enderror
            </label>
        </div>

                <div class="mb-3">
            <label class="form-label">Edad</label>
            <input id="edad" name="edad" class="form-control" value="{{ old('edad') }}">
            <label class="txt-error" id="txt-edad">
                @error('edad') {{ $message }} @enderror
            </label>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input id="telefono" name="telefono" class="form-control" value="{{ old('telefono') }}">
            <label class="txt-error" id="txt-telefono">
                @error('telefono') {{ $message }} @enderror
            </label>
        </div>

        <div class="mb-3">
    <label class="form-label">Correo Electrónico</label>
    <input id="correo" name="correo" class="form-control" value="{{ old('correo') }}">
    <label class="txt-error" id="txt-correo">
        @error('correo') 
            {{ $message }} 
        @enderror
    </label>
</div>

        <div class="mb-4 d-flex justify-content-center">
            <div class="g-recaptcha" data-sitekey="6LcyDFAsAAAAANSBmbeMFK7qSVxI6AfoQeNGXPiX"></div>
        </div>

        <button type="submit" class="btn-submit">Enviar Datos</button>
    </form>
</div>


</body>
</html>