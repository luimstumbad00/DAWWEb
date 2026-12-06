<?php
// guardar.php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Recoger datos del formulario de forma segura
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $fabricante = $_POST['fabricante'];
    $anio = $_POST['anio'];
    $precio = $_POST['precio'];
    $estado = $_POST['estado'];
    $notas = $_POST['notas'];

    // 2. Manejo de la foto (simplificado: guardamos solo el nombre del archivo)
    $foto = "sin_foto.jpg"; // Valor por defecto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $nombre_archivo = $_FILES['foto']['name'];
        $ruta_temporal = $_FILES['foto']['tmp_name'];
        $carpeta_destino = 'img/'; // Asegúrate de crear esta carpeta en el servidor
        $ruta_final = $carpeta_destino . $nombre_archivo;
        
        if (move_uploaded_file($ruta_temporal, $ruta_final)) {
            $foto = $nombre_archivo; // Guardamos el nombre del archivo en el XML
        }
    }

    // 3. Cargar o crear el archivo XML
    $xml_file = 'coleccion.xml';

    if (file_exists($xml_file)) {
        $xml = simplexml_load_file($xml_file);
    } else {
        // Si el archivo no existe, creamos la estructura base
        $xml_string = '<?xml version="1.0" encoding="UTF-8"?><coleccion></coleccion>';
        $xml = new SimpleXMLElement($xml_string);
    }

    // 4. Crear el nuevo nodo automóvil y añadir los datos
    $nuevo_auto = $xml->addChild('automovil');
    $nuevo_auto->addChild('marca', htmlspecialchars($marca));
    $nuevo_auto->addChild('modelo', htmlspecialchars($modelo));
    $nuevo_auto->addChild('fabricante', htmlspecialchars($fabricante));
    $nuevo_auto->addChild('anio', htmlspecialchars($anio));
    $nuevo_auto->addChild('precio', htmlspecialchars($precio));
    $nuevo_auto->addChild('estado', htmlspecialchars($estado));
    $nuevo_auto->addChild('notas', htmlspecialchars($notas));
    $nuevo_auto->addChild('foto', htmlspecialchars($foto));

    // 5. Guardar el archivo XML actualizado en el servidor
    if ($xml->asXML($xml_file)) {
        // Éxito: Redirigir de vuelta a la página principal
        header('Location: index.php?status=success');
        exit();
    } else {
        // Error al guardar
        echo "Error: No se pudo guardar el archivo XML. Verifica los permisos de escritura.";
    }

} else {
    // Si intentan acceder a guardar.php directamente sin POST, redirigir
    header('Location: index.php');
    exit();
}
?>