<?php
// Array de libros de ejemplo
$libros = [
    [
        "titulo" => "cuentos de hadas",
        "descripcion" => "Cuentos de Hadas de Stephen King sigue a Charlie Reade, un joven que descubre un mundo mágico lleno de peligros y maravillas. Con el estilo único de King, combina fantasía y terror en una épica lucha entre el bien y el mal.",
        "imagen" => "imgp/lterror.jpeg"
    ],
    [
        "titulo" => "el valle del terror",
        "descripcion" => "El Valle del Terror de Arthur Conan Doyle sigue a Sherlock Holmes investigando el asesinato de John Douglas, vinculado a su oscuro pasado con una banda criminal en Estados Unidos.",
        "imagen" => "imgp/Vterror.jpg"
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros - BookPark</title>
    <link rel="stylesheet" href="estilop/estilop.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="js/otros.js" defer></script>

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

        <h2 class="text-center mt-4">Libros disponibles</h2>
        <div class="contenedor">
            <?php 
            // Recorro todos los libros guardados en el array 
            // La variable $i se usa para poder ver cada libro
            for ($i = 0; $i < count($libros); $i++): ?>
                <div class="seccion">
                    <img src="<?= $libros[$i]['imagen'] ?>" alt="<?= $libros[$i]['titulo'] ?>">
                    <h3 id="tit"><?= $libros[$i]['titulo'] ?></h3>
                    <p id="tit3"><?= $libros[$i]['descripcion'] ?></p>
                </div>
            <?php endfor; ?>
        </div>

        <div id="footer" class="text-center mt-5">
            <strong>TELÉFONO:</strong> +34 987 654 321
            <p><strong>bookpark123@gmail.com</strong></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
