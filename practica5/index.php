<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Coleccionando coches que me gustan</h1>

<p>Espacio mara dar de alta un coche</p>

<form action="./recursos/respuesta.php"
method = "post"
enctypes="multipar/form-data">


<label for="nombreCoche">Escribe el modelo del carro</label>
<input type="text" name = "nombreCoche" id = "nombreCoche" size = "40" maxlength = "80"
placeholder = "Tienes un maximo de 80 caracteres"
required>

<input type="submit" value="Enciar Datos">

</form>


</body>
</html>