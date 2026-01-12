<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="">
        <div>
            <label for="">Nombre</label>
            <input required id="nombre" name="nombre"><br>
            <label style="color:red" id="txt-nombre"></label>
        </div>
    </form>
</div>

<script>
   function validar(){
        var nombre = document.getElementById("nombre").value;
        if(nombre==''){
            alert("⚠️ Todos los campos son obligatorios.");
            return false;
        }
    }
    </script>
</body>
</html>