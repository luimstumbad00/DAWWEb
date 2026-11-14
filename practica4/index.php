<!DOCTYPE html>
<html lang="en">
<head>

<?php

$misionESCOM= "<h2>Mision</h2>
<p>La Escuela Superior de Cómputo es una Unidad Académica 
líder en la formación de profesionales integrales en las áreas de Sistemas 
Computacionales, Inteligencia Artificial y Ciencia de Datos, con amplio sentido
social, contribuyendo al desarrollo tecnológico, científico y económico del país, 
coadyuvando a la sustentabilidad y observando estándares internacionales de calidad educativa.</p>";

$visionESCOM= "<h2>Vision</h2>
<p>La Escuela Superior de Cómputo será líder en Latinoamérica en la formación 
integral de profesionales en el área de la computación, con estándares internacionales de calidad 
educativa, promoviendo la responsabilidad en sus alumnos para con su entorno, el sentido social y 
el respeto a la pluralidad. Propiciando la innovación y el emprendimiento para contribuir al desarrollo económico y tecnológico del país.</p>";

$politicasESCOM="<h2>Políticas</h2>
<p>Nuestro compromiso es proporcionar servicios y productos educativos de 
calidad mediante la oferta de programas académicos, científicos y tecnológicos de educación superior 
pertinentes, que nos permitan contribuir con la misión y visión institucionales, con alto compromiso 
de responsabilidad social, procesos de transparencia, medidas de seguridad y protección de datos, así 
como gestión de la propiedad intelectual y la mejora continua del Sistema de Gestión para Organizaciones 
Educativas (SGOE) a través del cumplimiento de sus requisitos.</p>";
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESCOM</title>
</head>
<body>

<header>
<h1>Oferta academica en ESCOM</h1>

</header>

<?php

echo $misionESCOM;
echo $visionESCOM;
echo $politicasESCOM;

?>

<nav>
    <?php

    $enlaces[0] = "./elementos/2020.isc.php";
$enlaces[1] = "Plan curricular ISC ";
$enlaces[2] = "Ir al plan de estudios de ISC ";

echo "<a href='" . $enlaces[0] . "' 
title='" . $enlaces[1] . "' 
target='_blank'>" 
. $enlaces[2] . "</a>";

    ?>

   

    
</body>
</html>