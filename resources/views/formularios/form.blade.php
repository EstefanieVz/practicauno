<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{route('guardar')}}" method="GET">
        <div>
            <label for="">Nombre</label>
            <input id="nombre" name="nombre"><br>
            <label style="color:red" id="txt-nombre">
                @error('nombre')
                    {{ $message }}
                @enderror
            </label>
        </div>
        <div>
            <label for="">Apellidos</label>
            <input id="apellidos" name="apellidos"><br>
            <label style="color:red" id="txt-apellidos">
                @error('apellidos')
                    {{ $message }}
                @enderror
            </label>
        </div>
        <div>
            <label for="">Telefono</label>
            <input id="telefono" name="telefono"><br>
            <label style="color:red" id="txt-telefono">
                @error('telefono')
                    {{ $message }}
                @enderror
            </label>
        </div>
        <div>
            <label for="">Correo</label>
            <input id="correo" name="correo"><br>
            <label style="color:red" id="txt-correo">
                @error('correo')
                    {{ $message }}
                @enderror
            </label>
        </div>
        <input type="submit">
    </form>
</div>
</body>

{{-- <script>
   function validar(){
        var nombre = document.getElementById("nombre").value;
        var apellidos = document.getElementById("apellidos").value;
        var telefono = document.getElementById("telefono").value;
        var correo = document.getElementById("correo").value;
        if(nombre=='' || apellidos=='' || telefono=='' || correo==''){
            alert("⚠️ Todos los campos son obligatorios.");
            return false;
        }
    }
    </script> --}}

</html>