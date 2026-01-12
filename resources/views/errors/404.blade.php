<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Perdido en el Espacio</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        /* --- Variables de Color (Paleta Azul/Morado) --- */
        :root {
            --bg-dark: #090a0f;
            --bg-deep-blue: #1b2735;
            --purple-neon: #bd00ff;
            --blue-neon: #00e1ff;
            --text-white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            /* Fondo degradado radial para dar profundidad de espacio */
            background: radial-gradient(ellipse at bottom, var(--bg-deep-blue) 0%, var(--bg-dark) 100%);
            height: 100vh;
            overflow: hidden; /* Evita scrollbars por elementos animados */
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-white);
            position: relative;
        }

        /* --- Contenedor Principal --- */
        .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 80%;
            max-width: 1200px;
            z-index: 10; /* Asegura que el contenido esté sobre el fondo */
        }

        /* --- Sección de Texto --- */
        .text-content {
            flex: 1;
            padding-right: 50px;
        }

        .error-code {
            font-size: 12rem;
            font-weight: 900;
            line-height: 1;
            /* Efecto de texto "glitch" con sombras de colores */
            text-shadow: 3px 3px 0px var(--purple-neon), -3px -3px 0px var(--blue-neon);
            position: relative;
            animation: glitch-pulse 3s infinite alternate;
        }

        .error-title {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .error-description {
            font-size: 1.1rem;
            margin-bottom: 40px;
            opacity: 0.8;
            max-width: 500px;
        }

        /* --- Botón Animado --- */
        .btn-home {
            display: inline-block;
            padding: 15px 40px;
            background: transparent;
            color: var(--blue-neon);
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            border: 2px solid var(--blue-neon);
            border-radius: 50px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 225, 255, 0.2);
        }

        /* Efecto hover del botón (llenado) */
        .btn-home:hover {
            background: var(--blue-neon);
            color: var(--bg-dark);
            box-shadow: 0 0 30px rgba(0, 225, 255, 0.6);
        }

        /* --- Sección Gráfica (Astronauta) --- */
        .graphic-content {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .astronaut-svg {
            width: 100%;
            max-width: 500px;
            height: auto;
            /* Animación principal de flotación */
            animation: float 6s ease-in-out infinite;
        }

        /* --- Elementos de Fondo Animados (Estrellas) --- */
        .star {
            position: absolute;
            background-color: var(--text-white);
            border-radius: 50%;
            z-index: 1;
            opacity: 0.5;
            animation: twinkle 4s infinite ease-in-out;
        }
        /* Posicionamos algunas estrellas manualmente */
        .s1 { width: 3px; height: 3px; top: 20%; left: 15%; animation-delay: 0s; }
        .s2 { width: 2px; height: 2px; top: 30%; left: 80%; animation-delay: 1s; }
        .s3 { width: 4px; height: 4px; top: 70%; left: 25%; animation-delay: 2s; }
        .s4 { width: 2px; height: 2px; top: 80%; left: 75%; animation-delay: 0.5s; }
        .s5 { width: 3px; height: 3px; top: 50%; left: 50%; animation-delay: 3s; }


        /* --- DEFINICIÓN DE ANIMACIONES (Keyframes) --- */

        /* 1. Flotar (para el astronauta) */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(3deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        /* 2. Pulso Glitch (para el número 404) */
        @keyframes glitch-pulse {
            0% { opacity: 1; transform: scale(1); filter: blur(0px); }
            90% { opacity: 0.9; transform: scale(0.98); filter: blur(1px); }
            100% { opacity: 1; transform: scale(1); filter: blur(0px); }
        }

        /* 3. Centelleo (para las estrellas) */
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.2); }
        }


        /* --- Responsive Design (Móvil) --- */
        @media (max-width: 968px) {
            .container {
                flex-direction: column-reverse; /* El astronauta arriba en móvil */
                text-align: center;
            }
            .text-content {
                padding-right: 0;
                margin-top: 40px;
            }
            .error-code { font-size: 8rem; }
            .astronaut-svg { max-width: 300px; }
            .error-description { margin: 0 auto 40px auto; }
        }
    </style>
</head>
<body>

    <div class="star s1"></div>
    <div class="star s2"></div>
    <div class="star s3"></div>
    <div class="star s4"></div>
    <div class="star s5"></div>

    <main class="container">
        <div class="text-content">
            <h1 class="error-code">404</h1>
            <h2 class="error-title">Houston, tenemos un problema</h2>
            <p class="error-description">Parece que te has desviado de la órbita. La página que buscas se ha perdido en el espacio profundo.</p>
            <a href="{{url('/')}}" class="btn-home">Volver a la Tierra</a>
        </div>

        <div class="graphic-content">
            <svg class="astronaut-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500">
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#bd00ff;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#00e1ff;stop-opacity:1" />
                    </linearGradient>
                     <filter id="glow">
                        <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                        <feMerge>
                            <feMergeNode in="coloredBlur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                </defs>
                <path fill="#1b2735" stroke="url(#grad1)" stroke-width="3" d="M180,200 c0,-40 20,-90 70,-90 c50,0 70,50 70,90 l0,100 c0,30 -20,50 -70,50 c-50,0 -70,-20 -70,-50 z" />
                <path fill="#ffffff" d="M200,230 c0,-50 100,-50 100,0 l10,120 c0,30 -30,40 -60,40 c-30,0 -60,-10 -60,-40 z" />
                 <circle cx="250" cy="180" r="60" fill="#ffffff" stroke="#e0e0e0" stroke-width="5"/>
                 <ellipse cx="250" cy="180" rx="50" ry="40" fill="url(#grad1)" filter="url(#glow)" />
                 <ellipse cx="235" cy="165" rx="15" ry="10" fill="rgba(255,255,255,0.4)" transform="rotate(-20 235 165)"/>
                <path fill="#ffffff" stroke="#e0e0e0" stroke-width="5" d="M200,250 Q150,220 120,180 Q110,160 130,150" stroke-linecap="round" />
                <path fill="#ffffff" stroke="#e0e0e0" stroke-width="5" d="M300,250 Q340,280 350,320" stroke-linecap="round" />
                 <path fill="#ffffff" stroke="#e0e0e0" stroke-width="5" d="M220,390 L210,450 M280,390 L290,450" stroke-linecap="round" />
                 <circle cx="250" cy="300" r="10" fill="#00e1ff" filter="url(#glow)" >
                    <animate attributeName="opacity" values="0.5;1;0.5" dur="2s" repeatCount="indefinite" />
                 </circle>
                 <circle cx="250" cy="330" r="8" fill="#bd00ff" filter="url(#glow)" >
                     <animate attributeName="opacity" values="1;0.5;1" dur="2s" repeatCount="indefinite" />
                 </circle>
            </svg>
        </div>
    </main>

</body>
</html>