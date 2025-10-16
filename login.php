<?php
// Inicio sesion
session_start();

// Conectar a la base de datos usando PDO

    $conexion = new PDO("mysql:host=localhost;dbname=bookpark", "root", "");
   
// Mensaje de error
$mensaje = "";

// Comprobar si el formulario hace una accion post
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recojo los datos del formulario
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    // Consulta para ver si el usuario y contraseña coinciden en la bd
    $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE login = :login AND password = :password");
    $consulta->bindParam(':login', $login);
    $consulta->bindParam(':password', $password);
    $consulta->execute();

    // Si encuentra un usuario te redirige a la pagina para entrar a la web
    if ($consulta->rowCount() == 1) {
        $_SESSION['login'] = $login;
        header("Location: admin.php");
        exit();
    } else {
        $mensaje = "Credenciales incorrectas.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - BookPark</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <?php if ($mensaje): ?>
        <p style="color: red;"><?php echo $mensaje; ?></p>
    <?php endif; ?>
    <form method="POST" action="login.php">
        <label>Usuario: <input type="text" name="login" required></label><br>
        <label>Contraseña: <input type="password" name="password" required></label><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
