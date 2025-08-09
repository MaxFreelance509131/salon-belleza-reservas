<?php
session_start();

// ¡CONTROL DE SEGURIDAD! Si el usuario no ha iniciado sesión, lo redirigimos al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

include 'db_conexion.php';
$id_usuario = $_SESSION['id_usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Panel - Salón de Belleza</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container dashboard">
        <div class="dashboard-header">
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>!</h2>
            <a href="logout.php">Cerrar Sesión</a>
        </div>
        
        <hr>

        <!-- SECCIÓN PARA CREAR NUEVA RESERVA -->
        <div class="form-container">
            <h3>Hacer una Nueva Reserva</h3>
            <?php
            if (isset($_GET['reserva']) && $_GET['reserva'] == 'success') {
                echo "<p class='success'>¡Tu reserva se ha realizado con éxito! Se ha enviado un correo de confirmación.</p>";
            }
            if (isset($_GET['reserva']) && $_GET['reserva'] == 'error') {
                echo "<p class='error'>Hubo un error al procesar tu reserva. Inténtalo de nuevo.</p>";
            }
            ?>
            <form action="procesar_reserva.php" method="post">
                <label for="servicio">Elige un servicio:</label>
                <select name="servicio" required>
                    <option value="Corte de Pelo">Corte de Pelo ($20)</option>
                    <option value="Manicura">Manicura ($15)</option>
                    <option value="Pedicura">Pedicura ($18)</option>
                    <option value="Tinte Completo">Tinte Completo ($50)</option>
                </select>

                <label for="fecha_reserva">Fecha:</label>
                <input type="date" name="fecha_reserva" required>

                <label for="hora_reserva">Hora:</label>
                <input type="time" name="hora_reserva" min="09:00" max="18:00" step="3600" required>
                
                <button type="submit">Reservar Ahora</button>
            </form>
        </div>

        <hr>

        <!-- SECCIÓN PARA VER RESERVAS EXISTENTES -->
        <div class="reservas-list">
            <h3>Mis Próximas Reservas</h3>
            <?php
            // Consultar las reservas del usuario actual
            $stmt = $conn->prepare("SELECT servicio, fecha_reserva, hora_reserva FROM reservas WHERE id_usuario = ? AND fecha_reserva >= CURDATE() ORDER BY fecha_reserva, hora_reserva");
            $stmt->bind_param("i", $id_usuario);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>Servicio</th><th>Fecha</th><th>Hora</th></tr>";
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($fila['servicio']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['fecha_reserva']) . "</td>";
                    echo "<td>" . htmlspecialchars(date("g:i a", strtotime($fila['hora_reserva']))) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Aún no tienes ninguna reserva próxima.</p>";
            }
            $stmt->close();
            ?>
        </div>
    </div>
</body>
</html>