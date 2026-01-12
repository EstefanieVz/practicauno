<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Estelar | Formulario Dark</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;900&display=swap" rel="stylesheet">
    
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
            /* El mismo fondo de la página de error */
            background: radial-gradient(ellipse at bottom, var(--bg-deep-blue) 0%, var(--bg-dark) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: var(--white);
        }

        /* --- Tarjeta con Efecto Cristal (Glassmorphism) --- */
        .form-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
            border-radius: 20px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        .form-card h2 {
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center;
            margin-bottom: 2rem;
            background: linear-gradient(to right, var(--blue-neon), var(--purple-neon));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--blue-neon);
            text-transform: uppercase;
            margin-left: 5px;
        }

        /* --- Inputs Estilo Oscuro --- */
        .form-control {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--white);
            border-radius: 10px;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.5);
            color: var(--white);
            border-color: var(--blue-neon);
            box-shadow: 0 0 15px rgba(0, 225, 255, 0.3);
            outline: none;
        }

        /* --- Validaciones Neón --- */
        .form-control.is-invalid {
            border-color: var(--error-neon) !important;
            box-shadow: 0 0 10px rgba(255, 0, 85, 0.2);
        }

        .form-control.is-valid {
            border-color: var(--success-neon) !important;
            box-shadow: 0 0 10px rgba(0, 255, 136, 0.2);
        }

        .error-text {
            color: var(--error-neon);
            font-size: 0.75rem;
            margin-top: 5px;
            font-weight: 600;
            display: none;
        }

        /* --- Botón de Envío --- */
        .btn-submit {
            background: transparent;
            color: var(--blue-neon);
            border: 2px solid var(--blue-neon);
            width: 100%;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: var(--blue-neon);
            color: var(--bg-dark);
            box-shadow: 0 0 25px rgba(0, 225, 255, 0.5);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Registro</h2>
    <form id="registrationForm" novalidate>
        
        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" id="userName" class="form-control" placeholder="Nombre de astronauta">
            <div id="nameError" class="error-text">Mínimo 3 letras, sin números.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" id="userEmail" class="form-control" placeholder="correo@estelar.com">
            <div id="emailError" class="error-text">Email no válido.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" id="userPass" class="form-control" placeholder="••••••••">
            <div id="passError" class="error-text">Min. 8 caracteres (letras y números).</div>
        </div>

        {{-- <button type="submit" class="btn-submit">Lanzamiento</button> --}}
        <button onclick="validar()" class="btn-submit">Lanzamiento</button>

    </form>
{{-- 
    <form action="">
        <div>
            <label for="">Nombre</label>
            <input required id="nombre" name="nombre"><br>
            <label style="color:red" id="txt-nombre"></label>
        </div>
    </form>
</div> --}}

<script>
  
//   function validar(){
//         var nombre = document.getElementById("nombre").value;
//         if(nombre==''){
//             alert("⚠️ Todos los campos son obligatorios.");
//             return false;
//         }
//     }

    function validar(){
        var usuario = document.getElementById("userName").value;
        var email = document.getElementById("userEmail").value;
        var password = document.getElementById("userPass").value;
        if(usuario=='' || email=='' || password==''){
            alert("⚠️ Todos los campos son obligatorios.");
            return false;
        }
    }

    const form = document.getElementById('registrationForm');
    const inputs = document.querySelectorAll('.form-control');

    const patterns = {
        userName: /^[a-zA-ZÀ-ÿ\s]{3,40}$/,
        userEmail: /^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+$/,
        userPass: /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/
    };

    const validateField = (input) => {
        const fieldId = input.id;
        const value = input.value.trim();
        const isValid = patterns[fieldId].test(value);
        const errorDiv = document.getElementById(fieldId.replace('user', '').toLowerCase() + 'Error');

        if (isValid) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            errorDiv.style.display = 'none';
            return true;
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            errorDiv.style.display = 'block';
            return false;
        }
    };

    inputs.forEach(input => {
        input.addEventListener('keyup', () => validateField(input));
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        let valid = true;
        inputs.forEach(input => { if(!validateField(input)) valid = false; });

        if(valid) {
            alert('🚀 ¡Misión iniciada! Datos enviados correctamente.');
            form.reset();
            inputs.forEach(i => i.classList.remove('is-valid'));
        }
    });
</script>

</body>
</html>