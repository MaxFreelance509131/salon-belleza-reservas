<?php
session_start();
include 'db_conexion.php';

$email = $_POST['email'];
$password = $_POST['password'];

// Preparar la consulta para buscar al usuario por email
$stmt = $conn->prepare("SELECT id, nombre, password_hash FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

// Verificar si se encontró un usuario
if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    // Verificar si la contraseña coincide con el hash guardado
    if (password_verify($password, $usuario['password_hash'])) {
        // La contraseña es correcta. Creamos las variables de sesión.
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nombre_usuario'] = $usuario['nombre'];
        $_SESSION['email_usuario'] = $email; // Guardamos el email para usarlo luego

        // Redirigir al dashboard
        header("Location: dashboard.php");
        exit();
    }
}

// Si algo falló (usuario no encontrado o contraseña incorrecta), redirigir de vuelta al login con un error.
header("Location: login.php?error=1");
exit();

$stmt->close();
$conn->close();
?>