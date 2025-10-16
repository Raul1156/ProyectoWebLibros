<?php

// Me conecto a la bd de Bookpark usando pdo
$pdo = new PDO("mysql:host=localhost;dbname=bookpark;charset=utf8", "root", "");


// Recojo los datos del formulario
$titulo = trim($_POST['titulo']);
$editorial = trim($_POST['editorial']);
$paginas = (int) $_POST['paginas'];
$autor = trim($_POST['autor']);
$sinopsis = trim($_POST['sinopsis']);
$genero = trim($_POST['genero']);

// Comprobar si los campos obligatorios no estan vaciod
if ($titulo === '' || $editorial === '' || $genero === '') {
    header("Location: Proyecto2.php?error=1");
    exit();
}

// HAgo el insert 
$insercion = $pdo->prepare("
    INSERT INTO libros (Titulo, Editorial, Paginas, Autor, Sinopsis, Genero)
    VALUES (:titulo, :editorial, :paginas, :autor, :sinopsis, :genero)
");

// Asigno los valores a los parametros
$insercion->bindParam(':titulo', $titulo);
$insercion->bindParam(':editorial', $editorial);
$insercion->bindParam(':paginas', $paginas);
$insercion->bindParam(':autor', $autor);
$insercion->bindParam(':sinopsis', $sinopsis);
$insercion->bindParam(':genero', $genero);

// Ejecuto la consulta
if ($insercion->execute()) {
    header("Location: Proyecto.php");
    exit();
} else {
    header("Location: Proyecto2.php?error=1");
    exit();
}
?>
