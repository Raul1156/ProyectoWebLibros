<?php
session_start();
//Comprobar si el login es de admin, solo el admin puede acceder al formulario
if (!isset($_SESSION['login']) || $_SESSION['login'] !== 'admin') {
    echo "No eres admin.";
    exit();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Introducir Nuevo Libro</title>
    <link rel="stylesheet" href="estilop/estilop2.css">
    <script src="js/formulario.js" defer></script>
</head>
<body>
    <div class="container">
        <div id="titulo"><strong>BOOKPARK</strong>
            <nav>
                <ul class="navegacion">
                    <li><a href="Proyecto.php">INICIO</a></li>
                    <li><a href="Proyecto2.php">PETICIONES</a></li>
                    <li><a href="Proyecto4.php">BUSQUEDA DETALLADA</a></li>
                </ul>
            </nav>
        </div>

        <div id="contenedor">
            <p id="tit"><strong>INTRODUCIR NUEVO LIBRO:</strong></p>
        
            <?php if (isset($_GET['error'])): ?>
                <p>Error al insertar libro. </p>
            <?php endif; ?>

            <form id="formulario" action="insertar_libro.php" method="POST">

                <p id="form">TÍTULO DEL LIBRO:</p>
                <input type="text" name="titulo" required>

                <p id="form">EDITORIAL:</p>
                <input type="text" name="editorial" required>

                <p id="form">PÁGINAS:</p>
                <input type="number" name="paginas" min="1">

                <p id="form">GÉNERO:</p>
                <select name="genero">
                    <option value="terror">Terror</option>
                    <option value="cocina">Cocina</option>
                    <option value="fantasia">Fantasía</option>
                    <option value="romance">Romance</option>
                    <option value="otro">Otro</option>
                </select>

                <p id="form">AUTOR:</p>
                <input type="text" name="autor" required>

                <p id="form">SINOPSIS:</p>
                <textarea name="sinopsis" cols="3" rows="2" required></textarea>

                <button type="submit">Enviar</button>
            </form>
        </div>

        <div id="footer">
            <strong>TELÉFONO:</strong> +34 987 654 321
            <p><strong>bookpark123@gmail.com</strong></p>
        </div>
    </div>
</body>
</html>
