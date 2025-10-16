<?php
// Array con los distintos generos
$generos = [
    [
        'titulo' => 'TERROR',
        'descripcion' => 'Los libros de terror más buscados',
        'imagen' => 'imgp/TERROR.png'
    ],
    [
        'titulo' => 'COCINA',
        'descripcion' => 'Las mejores recetas',
        'imagen' => 'imgp/cocina.jpg'
    ],
    [
        'titulo' => 'FANTASIA',
        'descripcion' => 'Las mejores aventuras',
        'imagen' => 'imgp/Fantasia.jpg'
    ],
    [
        'titulo' => 'ROMANCE',
        'descripcion' => 'Las historias de amor más conmovedoras',
        'imagen' => 'imgp/romance.png'
    ]
];

// Recojo el filtro enviado
// Si no hay ninguno se queda vacio
// Hay que pasar todo a minusculas para que no haya un problema
$filtro = isset($_GET['genero']) ? strtolower($_GET['genero']) : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BookPark</title>
    <link rel="stylesheet" href="estilop/estilop.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function buscarLibro() {
            var query = document.getElementById("busqueda").value.toLowerCase();
            window.location.href = 'busqueda.php?query=' + encodeURIComponent(query);
        }

        function aplicarFiltro() {
            const genero = document.getElementById("genre").value;
            window.location.href = 'Proyecto.php?genero=' + encodeURIComponent(genero);
        }

        function borrarFiltro() {
            window.location.href = 'Proyecto.php';
        }

        function aparecerFiltro() {
            const filtro = document.getElementById("filterForm");
            filtro.style.display = (filtro.style.display === "none" || filtro.style.display === "") ? "block" : "none";
        }
    </script>
</head>
<body>
    <div class="contenedor">
        <div id="titulo"><strong>BOOKPARK</strong>
            <nav>
                <ul class="navegacion">
                    <li><a href="Proyecto.php">INICIO</a></li>
                    <li><a href="Proyecto2.php">PETICIONES</a></li>
                    <li><a href="Proyecto4.php">BUSQUEDA DETALLADA</a></li>
                </ul>
            </nav>
        </div>
        <div id="container">
            <p id="buscador">BUSCAR POR GENEROS:</p>
            <input type="text" id="busqueda" placeholder="Cuentos de hadas" required>
            <a href="Proyecto3.php" onclick="buscarLibro()">BUSCAR</a>
            <button type="button" onclick="aparecerFiltro()">Opciones de filtrado</button>

            <div id="filterForm" style="display: none;">
                <label for="genre">Género:</label>
                <select name="genre" id="genre">
                    <option value="terror">Terror</option>
                    <option value="cocina">Cocina</option>
                    <option value="fantasia">Fantasía</option>
                    <option value="romance">Romance</option>
                </select>
                <button type="button" onclick="aplicarFiltro()">Aplicar Filtros</button>
                <button type="button" onclick="borrarFiltro()">Borrar Filtros</button>
            </div>

            <p id="tit"><strong>GENEROS MAS BUSCADOS</strong></p>
            <div id="row" class="row">
                <?php
                    // Recorro todos los géneros del array
                    for ($i = 0; $i < count($generos); $i++) {
                        // se pasa el genero a minusculas para comparar
                        $titulo = strtolower($generos[$i]['titulo']);

                        // Si el filtro indica un genero lo muestro
                        if ($filtro == '' || $titulo == $filtro) {
                            echo '<div class="col-12 col-md-4 mb-4">';
                            echo '  <div class="seccion">';
                            echo '    <img src="' . $generos[$i]['imagen'] . '" alt="' . $generos[$i]['titulo'] . '">';
                            echo '    <p id="tit3">' . $generos[$i]['titulo'] . '</p>';
                            echo '    <p>' . $generos[$i]['descripcion'] . '</p>';
                            echo '  </div>';
                            echo '</div>';
                        }
                    }
                ?>
            </div>

            <div id="footer">
                <strong>TELÉFONO:</strong> +34 987 654 321
                <p><strong>bookpark123@gmail.com</strong></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
