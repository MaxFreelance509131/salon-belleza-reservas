<?php
session_start();
include 'db_conexion.php';
include 'enviar_correo.php'; // Incluimos nuestro archivo de envío de correos

// Seguridad: verificar que el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Recoger datos del formulario y de la sesión
$id_usuario = $_SESSION['id_usuario'];
$nombre_usuario = $_SESSION['nombre_usuario'];
$email_usuario = $_SESSION['email_usuario'];
$servicio = $_POST['servicio'];
$fecha_reserva = $_POST['fecha_reserva'];
$hora_reserva = $_POST['hora_reserva'];

// Preparar la consulta para insertar la reserva
$stmt = $conn->prepare("INSERT INTO reservas (id_usuario, servicio, fecha_reserva, hora_reserva) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $id_usuario, $servicio, $fecha_reserva, $hora_reserva);

if ($stmt->execute()) {
    // Si la reserva se guardó en la BD, intentamos enviar el correo
    enviarCorreoConfirmacion($email_usuario, $nombre_usuario, $servicio, $fecha_reserva, $hora_reserva);

    // Redirigir al dashboard con un mensaje de éxito
    header("Location: dashboard.php?reserva=success");
    exit();
} else {
    // Si hubo un error, redirigir con un mensaje de error
    header("Location: dashboard.php?reserva=error");
    exit();
}

$stmt->close();
$conn->close();
?>