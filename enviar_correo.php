
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar las clases de PHPMailer
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

function enviarCorreoConfirmacion($email_destinatario, $nombre_destinatario, $servicio, $fecha, $hora) {
    $mail = new PHPMailer(true);
    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'tu_correo@gmail.com'; // TU CORREO DE GMAIL
        $mail->Password = 'xxxx xxxx xxxx xxxx'; // TU CONTRASEÑA DE APLICACIÓN
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Destinatarios
        $mail->setFrom('tu_correo@gmail.com', 'Salón de Belleza Bella');
        $mail->addAddress($email_destinatario, $nombre_destinatario);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Confirmacion de tu reserva';
        $mail->Body    = "Hola $nombre_destinatario,<br><br>¡Tu reserva ha sido confirmada!<br><b>Servicio:</b> $servicio<br><b>Fecha:</b> $fecha<br><b>Hora:</b> $hora<br><br>¡Te esperamos!";
        $mail->AltBody = "Tu reserva ha sido confirmada. Servicio: $servicio, Fecha: $fecha, Hora: $hora.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Puedes registrar el error en lugar de mostrarlo
        // echo "El mensaje no pudo ser enviado. Mailer Error: {$mail->ErrorInfo}";
        return false;
    }
}
?>