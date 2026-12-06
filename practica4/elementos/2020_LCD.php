
<?php

// Normalizar nombres para evitar problemas con mayúsculas y acentos
function normalizarMateria($nombre)
{
    $nombre = trim($nombre);
    // No todos los servidores tienen habilitada la extensión mbstring.
    $nombre = strtr($nombre, [
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ñ' => 'n',
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n'
    ]);
    return strtolower($nombre);
}

// Calificaciones obtenidas hasta tercer semestre
$calificaciones = [

    "Fundamentos de Programación" => 8,
    "Matemáticas Discretas" => 8,
    "Comunicación Oral y Escrita" => 9,
    "Cálculo" => 8,
    "Introducción a la Ciencia de Datos" => 9,

    "Algoritmos y Estructuras de Datos" => 9,
    "Álgebra Lineal" => 9,
    "Ética y Legalidad" => 10,
    "Cálculo Multivariable" => 10,
    "Fundamentos Económicos" => 8,

    "Análisis y Diseño de Algoritmos" => 9,
    "Programación para Ciencia de Datos" => 9,
    "Bases de Datos" => 7,
    "Probabilidad" => 7,
    "Métodos Numéricos" => 7,
    "Finanzas Empresariales" => 7
];

// Crear arreglo con nombres normalizados
$calificacionesNormalizadas = [];

foreach ($calificaciones as $materia => $calificacion) {
    $calificacionesNormalizadas[normalizarMateria($materia)] = $calificacion;
}

// Ubicación del CSV
$archivoCSV = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'materias' . DIRECTORY_SEPARATOR . 'LCD.csv';

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LCD - ESCOM</title>

    <link rel="stylesheet" href="../estilos/enlaces.css">

    <style>
        .resumen {
            padding: 20px;
            margin: 20px 0;
            background: var(--bg-200);
            border: 1px solid var(--bg-300);
        }

        .promedio {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary-300);
        }

        .tabla-materias {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 13px;
            color: var(--text-100);
            background: var(--bg-200);
        }

        .tabla-materias th {
            background: var(--primary-100);
            color: white;
            padding: 9px;
        }

        .tabla-materias td {
            padding: 8px;
            border-bottom: 1px solid var(--primary-100);
            color: var(--text-100);
        }

        .tabla-materias tr:nth-child(even) {
            background: var(--bg-100);
        }

        .calificacion {
            text-align: center;
            font-weight: bold;
        }

        .pendiente {
            color: var(--primary-300);
            font-weight: normal;
        }

        .semestre {
            background: var(--bg-300);
            color: white;
            padding: 10px;
            margin-top: 25px;
            text-align: center;
        }
    </style>

</head>

<body>

    <h1>Licenciatura en Ciencia de Datos</h1>

    <h2>Mi avance académico</h2>

    <?php

    if (!file_exists($archivoCSV)) {

        echo "<p>No se encontró el archivo LCD.csv</p>";

    } else {

        $archivo = fopen($archivoCSV, "r");

        if ($archivo === false) {

            echo "<p>No se pudo abrir el archivo CSV.</p>";

        } else {

            // Leer encabezados
            $encabezados = fgetcsv($archivo, 0, ",", '"', "\\");

            if ($encabezados === false) {

                echo "<p>El archivo CSV está vacío.</p>";

            } else {

                // Eliminar BOM
                $encabezados[0] = preg_replace(
                    '/^\xEF\xBB\xBF/',
                    '',
                    $encabezados[0]
                );

                // Identificar columnas
                $encabezados = array_map('trim', $encabezados);
                $columnas = array_flip($encabezados);

                $indiceSemestre = $columnas["Semestre"] ?? null;
                $indiceMateria = $columnas["Nombre de la Materia"] ?? null;

                if ($indiceSemestre === null || $indiceMateria === null) {

                    echo "<p>El CSV no contiene las columnas necesarias.</p>";

                } else {

                    $semestres = [];

                    $totalCalificaciones = 0;
                    $cantidadMaterias = 0;
                    $materiasPendientes = 0;

                    // Leer todas las materias
                    while (($fila = fgetcsv($archivo, 0, ",", '"', "\\")) !== false) {

                        if (count($fila) < count($encabezados)) {
                            continue;
                        }

                        $semestre = trim($fila[$indiceSemestre]);
                        $materia = trim($fila[$indiceMateria]);

                        if ($semestre === "" || $materia === "") {
                            continue;
                        }

                        $nombreNormalizado = normalizarMateria($materia);

                        // Comprobar si ya tiene calificación
                        if (isset($calificacionesNormalizadas[$nombreNormalizado])) {

                            $calificacion = $calificacionesNormalizadas[$nombreNormalizado];

                            $totalCalificaciones += $calificacion;
                            $cantidadMaterias++;

                        } else {

                            $calificacion = null;
                            $materiasPendientes++;

                        }

                        // Agrupar por semestre
                        $semestres[$semestre][] = [
                            "materia" => $materia,
                            "fila" => $fila,
                            "calificacion" => $calificacion
                        ];
                    }

                    fclose($archivo);

                    // Calcular promedio
                    $promedio = $cantidadMaterias > 0
                        ? $totalCalificaciones / $cantidadMaterias
                        : 0;

                    ?>

                    <div class="resumen">

                        <h2>Resumen académico</h2>

                        <p>Promedio general:</p>

                        <div class="promedio">
                            <?= number_format($promedio, 2) ?>
                        </div>

                        <p>
                            Materias cursadas:
                            <strong><?= $cantidadMaterias ?></strong>
                        </p>

                        <p>
                            Materias pendientes:
                            <strong><?= $materiasPendientes ?></strong>
                        </p>

                        <p>
                            Total de materias:
                            <strong>
                                <?= $cantidadMaterias + $materiasPendientes ?>
                            </strong>
                        </p>

                    </div>

                    <h2>Mapa curricular</h2>

                    <?php

                    // Mostrar cada semestre
                    foreach ($semestres as $semestre => $materias) {

                        echo "<h3 class='semestre'>SEMESTRE " .
                            htmlspecialchars($semestre) .
                            "</h3>";

                        echo "<table class='tabla-materias'>";

                        echo "<thead><tr>";

                        echo "<th>Nombre de la Materia</th>";

                        echo "<th>Propósito de la Unidad de Aprendizaje</th>";

                        echo "<th>Área de Formación</th>";

                        echo "<th>Créditos TEPIC</th>";

                        echo "<th>Calificación</th>";

                        echo "</tr></thead>";

                        echo "<tbody>";

                        foreach ($materias as $registro) {

                            $fila = $registro["fila"];

                            echo "<tr>";

                            // Nombre de la materia
                            echo "<td>" .
                                htmlspecialchars($registro["materia"]) .
                                "</td>";

                            // Propósito
                            echo "<td>" .
                                htmlspecialchars($fila[$columnas["Propósito de la Unidad de Aprendizaje"]] ?? "") .
                                "</td>";

                            // Área de formación
                            echo "<td>" .
                                htmlspecialchars($fila[$columnas["Área de Formación"]] ?? "") .
                                "</td>";

                            // Créditos
                            echo "<td>" .
                                htmlspecialchars($fila[$columnas["Créditos TEPIC"]] ?? "") .
                                "</td>";

                            // Calificación
                            if ($registro["calificacion"] !== null) {

                                echo "<td class='calificacion'>" .
                                    htmlspecialchars((string)$registro["calificacion"]) .
                                    "</td>";

                            } else {

                                echo "<td class='calificacion pendiente'>Pendiente</td>";

                            }

                            echo "</tr>";
                        }

                        echo "</tbody>";
                        echo "</table>";
                    }

                }
            }

            if (is_resource($archivo)) {
                fclose($archivo);
            }
        }
    }

    ?>

    <a href="../index.php">Regresar al inicio</a>

</body>
</html>
