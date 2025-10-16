<?php
// Inicio la sesion
session_start();

if (!isset($_SESSION['login'])) {
    // Si no esta se redirige a login
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BookPark</title>
</head>
<body>
    <h1>Bienvenido, <?php echo $_SESSION['login']; ?></h1>

    <ul>
        <li><a href="Proyecto.php">Entrar a BOOKPARK</a></li>
    </ul>
</body>
</html>
