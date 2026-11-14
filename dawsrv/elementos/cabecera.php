<?php

function crearPaginaCarrera(string $claveCarrera, string $delimitador = ',') {
    // Diccionario para convertir las siglas al nombre completo de la carrera
    $nombresCarreras = [
        'ISC' => 'Ingeniería en Sistemas Computacionales',
        'IIA' => 'Ingeniería en Inteligencia Artificial',
        'LCD' => 'Licenciatura en Ciencia de Datos'
    ];

    // Normalizar la clave a mayúsculas
    $clave = strtoupper(trim($claveCarrera));
    $nombreCompleto = $nombresCarreras[$clave] ?? $clave;

    // Ruta del archivo CSV (ejemplo: 'datos/ISC.csv', 'datos/IIA.csv', 'datos/LCD.csv')
    $rutaCSV = "datos/" . basename($clave) . ".csv";

    // 1. Estructura HTML y Cabecera (<head>)
    echo "<!DOCTYPE html>\n";
    echo "<html lang='es'>\n";
    echo "<head>\n";
    echo "    <meta charset='UTF-8'>\n";
    echo "    <meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
    echo "    <title>Plan de estudios de " . htmlspecialchars($nombreCompleto) . "</title>\n";
    echo "    <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                header { margin-bottom: 20px; }
                table { border-collapse: collapse; width: 100%; text-align: left; }
                th, td { border: 1px solid #ccc; padding: 10px; }
                th { background-color: #f2f2f2; }
              </style>\n";
    echo "</head>\n";

    // 2. Título principal (<body> y <header>)
    echo "<body>\n";
    echo "    <header>\n";
    echo "        <h1>Plan de estudios de la carrera " . htmlspecialchars($nombreCompleto) . "</h1>\n";
    echo "    </header>\n";

    // 3. Procesamiento e impresión de la tabla CSV
    echo "    <main>\n";
    if (!file_exists($rutaCSV)) {
        echo "        <p>El archivo de datos <strong>" . htmlspecialchars($rutaCSV) . "</strong> no fue encontrado.</p>\n";
    } else if (($gestor = fopen($rutaCSV, "r")) !== FALSE) {
        echo "        <table>\n";
        $esEncabezado = true;

        while (($datos = fgetcsv($gestor, 1000, $delimitador)) !== FALSE) {
            echo "            <tr>\n";
            foreach ($datos as $celda) {
                if ($esEncabezado) {
                    echo "                <th>" . htmlspecialchars($celda) . "</th>\n";
                } else {
                    echo "                <td>" . htmlspecialchars($celda) . "</td>\n";
                }
            }
            echo "            </tr>\n";
            $esEncabezado = false;
        }

        echo "        </table>\n";
        fclose($gestor);
    }
    echo "    </main>\n";

    // 4. Cierre del documento HTML
    echo "</body>\n";
    echo "</html>\n";
}