<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos enviados del usuario</title>

    <?php
        $nombre = $_POST['nombreCoche']

    ?>
</head>
<body>
    <h1>Datos de coleecion de usuario</h1>

    <p>Los datos son: 
    <?php
        echo $nombre;
    ?>
    </p>
</body>
</html>