<?php
session_start(); // Siempre iniciar la sesión en la parte superior

// Si el usuario ya inició sesión, redirigirlo al dashboard
if (isset($_SESSION['id_usuario'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Salón de Belleza</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Iniciar Sesión</h2>
        
        <?php
        // Mostrar mensaje de error si el login falló
        if (isset($_GET['error']) && $_GET['error'] == 1) {
            echo "<p class='error'>Correo o contraseña incorrectos.</p>";
        }
        // Mostrar mensaje de éxito si el registro fue correcto
        if (isset($_GET['status']) && $_GET['status'] == 'success') {
            echo "<p class='success'>¡Registro exitoso! Por favor, inicia sesión.</p>";
        }
        ?>

        <form action="procesar_login.php" method="post">
            <label for="email">Correo Electrónico:</label>
            <input type="email" name="email" required>
            
            <label for="password">Contraseña:</label>
            <input type="password" name="password" required>
            
            <button type="submit">Entrar</button>
        </form>
        <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a>.</p>
    </div>
</body>
</html>