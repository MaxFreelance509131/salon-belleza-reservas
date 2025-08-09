<?php
include 'db_conexion.php';

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = $_POST['password'];

// ¡IMPORTANTE! Hashear la contraseña por seguridad. NUNCA guardes contraseñas en texto plano.
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Preparar la consulta para evitar inyección SQL
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $email, $password_hash);

if ($stmt->execute()) {
    // Redirigir al login si el registro fue exitoso
    header("Location: login.php?status=success");
    exit();
} else {
    echo "Error al registrar el usuario: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>