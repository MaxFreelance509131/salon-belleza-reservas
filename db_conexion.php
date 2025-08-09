<?php
// Configuración de la base de datos
$servidor = "localhost";
$usuario_db = "root"; // Usuario por defecto de XAMPP
$password_db = "";    // Contraseña por defecto de XAMPP
$nombre_db = "salon_belleza_db";

// Crear conexión
$conn = new mysqli($servidor, $usuario_db, $password_db, $nombre_db);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
