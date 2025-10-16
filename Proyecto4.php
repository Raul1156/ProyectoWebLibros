<?php
$libro = null;         // Guardar datos del libro
$error = "";           // Mensaje de error

// Comprobar si el formulario hace una accion post
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Conexión a la bd
    $pdo = new PDO("mysql:host=localhost;dbname=bookpark;charset=utf8", "root", "");
  

    // Recojer el campo de titulo
    $titulo = trim($_POST['titulo']);

    // Si el campo no esta vacio
    if (!empty($titulo)) {

        // Consulta parqa ver los libros con titulo
        $consulta = $pdo->prepare("SELECT * FROM libros WHERE Titulo = :titulo");

        // Se une el valor al parametro
        $consulta->bindParam(':titulo', $titulo);

        // Hago la consulta
        $consulta->execute();

        // Comprar si hay algun libro
        if ($consulta->rowCount() > 0) {
            $libro = $consulta->fetch(); // Guardo el libro como array
        } else {
            $error = "No hay ningun libro con ese titulo";
        }

    } else {
        $error = "Introduce un título.";
    }

    // Acabar la conutla y la conexion
    $consulta = null;
    $pdo = null;
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Libro</title>
    <link rel="stylesheet" href="estilop/estilop4.css">
    <script src="js/otros2.js" defer></script>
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
        <h2>Buscar un libro por título</h2>
        <form method="POST" action="Proyecto4.php">
            <input type="text" name="titulo" placeholder="Introduce el título del libro">
            <button type="submit">Buscar</button>
        </form>

        <?php if ($error): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if ($libro): ?>
            <p id="tit"><strong><?php echo $libro['Titulo']; ?></strong></p>
            <div class="row">
                <div class="col-12 col-md-4 mb-4">
                    <div class="seccion">
                        <img src="<?php echo $libro['imagen'] ?? 'imgp/Vterror.jpg'; ?>" alt="Imagen del libro">
                        <p class="datos"><strong>Datos del libro:</strong></p>
                        <p class="edito">Editorial: <?php echo $libro['Editorial']; ?></p>
                        <p class="pag">Páginas: <?php echo $libro['Paginas']; ?></p>
                        <p class="Aut">Autor: <?php echo $libro['Autor']; ?></p>
                        <p class="sinop">Sinopsis:</p>
                        <p class="sin" style="display: none;"><?php echo $libro['Sinopsis']; ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div id="footer">
        <strong>TELÉFONO:</strong> +34 987 654 321
        <p><strong>bookpark123@gmail.com</strong></p>
    </div>
</div>
</body>
</html>
