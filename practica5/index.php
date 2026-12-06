<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Automóvil - Colección</title>
    <link rel="stylesheet" href="style.css"> <!-- Asegúrate de tener tu CSS -->
</head>
<body>
    <header>
        <h1>Agregar automóvil</h1>
        <p>Registra una nueva pieza en tu colección.</p>
    </header>

    <main>
        <form action="guardar.php" method="POST" enctype="multipart/form-data">
            <!-- Aquí va el formulario que describimos en el prompt anterior -->
            <div class="form-group">
                <label for="marca">Marca *</label>
                <select name="marca" id="marca" required>
                    <option value="">Selecciona una marca</option>
                    <option value="Hot Wheels">Hot Wheels</option>
                    <option value="Matchbox">Matchbox</option>
                </select>
            </div>
            <!-- ... resto de campos ... -->
            <div class="form-group full-width">
                <label for="notas">Notas (opcional)</label>
                <textarea name="notas" id="notas" rows="4" placeholder="Añade detalles..."></textarea>
            </div>

            <div class="form-actions full-width">
                <button type="reset" class="btn-limpiar">Limpiar</button>
                <button type="submit" class="btn-guardar">Guardar</button>
            </div>
        </form>

        <!-- Sección para ver la colección actual -->
        <section class="coleccion-actual">
            <h2>Mi Colección</h2>
            <div class="grid-coleccion">
                <?php
                // Leer y mostrar el XML actual
                if (file_exists('coleccion.xml')) {
                    $xml = simplexml_load_file('coleccion.xml');
                    foreach ($xml->automovil as $auto) {
                        echo '<article class="auto-card">';
                        echo '<h3>' . htmlspecialchars($auto->marca) . ' ' . htmlspecialchars($auto->modelo) . '</h3>';
                        echo '<p>Fabricante: ' . htmlspecialchars($auto->fabricante) . '</p>';
                        echo '<p>Año: ' . htmlspecialchars($auto->anio) . '</p>';
                        echo '<p>Estado: ' . htmlspecialchars($auto->estado) . '</p>';
                        echo '<p>Notas: ' . htmlspecialchars($auto->notas) . '</p>';
                        // Nota: La imagen requeriría una subida real con move_uploaded_file
                        echo '</article>';
                    }
                } else {
                    echo '<p>Aún no hay automóviles en la colección.</p>';
                }
                ?>
            </div>
        </section>
    </main>

</body>
</html>