
<?php

function desplegartabla($carrera)
{
    // Información de las carreras
    $carreras = [

        "ISC" => [
            "nombre" => "Ingeniería en Sistemas Computacionales",

            "objetivo" => "Formar ingenieros en sistemas computacionales de sólida preparación científica y tecnológica en los ámbitos del desarrollo de software y hardware, que propongan, analicen, diseñen, desarrollen, implementen y gestionen sistemas computacionales a partir de tecnologías de vanguardia y metodologías, normas y estándares nacionales e internacionales de calidad; líderes de equipos de trabajo multidisciplinarios y multiculturales, con un alto sentido ético y de responsabilidad.",

            "ingreso" => "Los aspirantes deberán tener conocimientos en matemáticas, física e informática. Es también conveniente que posean conocimientos de inglés. Asimismo, deberán contar con habilidades como análisis y síntesis de información, razonamiento lógico y expresión oral y escrita, así como actitudes de respeto y responsabilidad.",

            "egreso" => "El egresado podrá desempeñarse en equipos multidisciplinarios e interdisciplinarios en los ámbitos del desarrollo de software y hardware, sustentando su actuación profesional en valores éticos y de responsabilidad social, con un enfoque de liderazgo y sostenibilidad en los sectores público y privado.",

            "atributos" => [
                "Modelar problemas en sistemas computacionales a partir de conocimientos de ciencias básicas e ingeniería.",
                "Resolver problemas en sistemas computacionales, con base en la metodología de desarrollo, análisis de resultados y toma de decisiones.",
                "Desarrollar sistemas computacionales de acuerdo a procesos de diseño, estándares de calidad y optimización de procesos.",
                "Integrar habilidades de liderazgo, comunicación efectiva y trabajo colaborativo para la planificación de tareas, cumplimiento de metas y análisis de riesgos.",
                "Asumir una actitud ética y crítica en su desempeño académico que considere su impacto económico, social y ambiental y que reconozca sus necesidades de actualización permanente."
            ],

            "laboral" => "El campo profesional es amplio y se encuentra en los sectores público y privado, consultorías, empresas del sector financiero, comercial y de servicios, organizaciones dedicadas a la innovación, entidades federales y estatales, así como en la creación de empresas emergentes (startups)."
        ],

        "IIA" => [
            "nombre" => "Ingeniería en Inteligencia Artificial",

            "objetivo" => "Formar expertos capaces de desarrollar sistemas inteligentes utilizando diferentes metodologías en las diferentes etapas de desarrollo y aplicando algoritmos en áreas como aprendizaje de máquina, procesamiento automático de lenguaje natural, visión artificial y modelos bioinspirados para atender las necesidades de los diferentes sectores de la sociedad a través de la generación de procesos y soluciones innovadoras.",

            "ingreso" => "Los estudiantes que ingresen al Instituto Politécnico Nacional deberán contar con los conocimientos y las habilidades básicas que garanticen un adecuado desempeño en el nivel al que solicitan su ingreso. Asimismo, deberán contar con las actitudes y valores necesarios para responsabilizarse de su proceso formativo y asumir una posición activa frente al estudio y al desarrollo de los proyectos y trabajos requeridos, coincidentes con el ideario y principios del IPN.",

            "egreso" => "El egresado de Ingeniería en Inteligencia Artificial se desempeñará colaborativamente en equipos multidisciplinarios en el análisis, diseño, implementación, validación, implantación, supervisión y gestión de sistemas inteligentes, aplicando algoritmos en áreas como aprendizaje de máquina, procesamiento automático de lenguaje natural, visión artificial y modelos bioinspirados; ejerciendo su profesión con liderazgo, ética y responsabilidad social.",

            "atributos" => [],

            "laboral" => "Este profesional podrá desempeñarse en el desarrollo y aplicación de Inteligencia Artificial en los ámbitos público y privado, especialmente en medicina personalizada, asistencia y movilidad para personas con discapacidad o de la tercera edad, ciudades inteligentes y sostenibles, transporte autónomo, identificación biométrica, detección de fraude, análisis de imágenes médicas y monitoreo ambiental."
        ]
    ];

    // Validar que la carrera exista
    if (!isset($carreras[$carrera])) {
        echo "<h2>La carrera solicitada no existe.</h2>";
        return;
    }

    $datos = $carreras[$carrera];

    // Ruta del CSV correspondiente
    $directorioMaterias = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'materias';
    $archivoCSV = $directorioMaterias . DIRECTORY_SEPARATOR . strtoupper(trim($carrera)) . '.csv';

    echo "<h1>" . htmlspecialchars($datos["nombre"]) . "</h1>";

    // OBJETIVO
    echo "<h2>Objetivo de la carrera</h2>";
    echo "<p>" . htmlspecialchars($datos["objetivo"]) . "</p>";

    // PERFIL DE INGRESO
    echo "<h2>Perfil de ingreso</h2>";
    echo "<p>" . htmlspecialchars($datos["ingreso"]) . "</p>";

    // PERFIL DE EGRESO
    echo "<h2>Perfil de egreso</h2>";
    echo "<p>" . htmlspecialchars($datos["egreso"]) . "</p>";

    // ATRIBUTOS
    echo "<h2>Atributos del egresado</h2>";

    if (!empty($datos["atributos"])) {
        echo "<ul>";

        foreach ($datos["atributos"] as $atributo) {
            echo "<li>" . htmlspecialchars($atributo) . "</li>";
        }

        echo "</ul>";
    } else {
        echo "<p>La página oficial de ESCOM no presenta un listado independiente de atributos para esta carrera.</p>";
    }

    // CAMPO LABORAL
    echo "<h2>Campo laboral</h2>";
    echo "<p>" . htmlspecialchars($datos["laboral"]) . "</p>";

    // TITULACIÓN
    echo "<h2>Opciones de titulación</h2>";

    $titulacion = [
        "Proyecto de investigación",
        "Tesis",
        "Memoria de experiencia profesional",
        "Examen de conocimiento por áreas",
        "Créditos de posgrado",
        "Seminario de titulación",
        "Escolaridad",
        "Curricular",
        "Práctica profesional"
    ];

    echo "<ol>";

    foreach ($titulacion as $opcion) {
        echo "<li>" . htmlspecialchars($opcion) . "</li>";
    }

    echo "</ol>";

    // MATERIAS DEL CSV
    echo "<h2>Mapa curricular y unidades de aprendizaje</h2>";

    if (!file_exists($archivoCSV)) {
        echo "<p>No se encontró el archivo CSV esperado en: " . htmlspecialchars($archivoCSV) . "</p>";
        return;
    }

    $archivo = fopen($archivoCSV, "r");

    if ($archivo === false) {
        echo "<p>No fue posible abrir el archivo CSV.</p>";
        return;
    }

    // Leer encabezados
    $encabezados = fgetcsv($archivo, 0, ",", '"', "\\");

    if ($encabezados === false) {
        echo "<p>El archivo CSV está vacío.</p>";
        fclose($archivo);
        return;
    }

    // Eliminar BOM si existe
    $encabezados[0] = preg_replace('/^\xEF\xBB\xBF/', '', $encabezados[0]);
    $encabezados = array_map('trim', $encabezados);

    echo "<table border='1' cellpadding='8' cellspacing='0'>";

    echo "<thead><tr>";

    foreach ($encabezados as $encabezado) {
        echo "<th>" . htmlspecialchars(trim($encabezado)) . "</th>";
    }

    echo "</tr></thead>";

    echo "<tbody>";

    // Leer todas las filas del CSV
    while (($fila = fgetcsv($archivo, 0, ",", '"', "\\")) !== false) {

        // Ignorar filas vacías
        if ($fila === [null] || $fila === false) {
            continue;
        }

        echo "<tr>";

        foreach ($encabezados as $indice => $encabezado) {

            $valor = $fila[$indice] ?? "";

            echo "<td>" . htmlspecialchars(trim($valor)) . "</td>";
        }

        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";

    fclose($archivo);
}

?>
