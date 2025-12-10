<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['email']) || empty($_POST['perfil'])) {
    header("Location: forgot_password.php");
    exit;
}

$email = $_POST['email'];
$perfil = $_POST['perfil'];

try {
    $conexion = conectarPDO($host, $user, $password, $bbdd);

    $tabla = ($perfil === 'ofertante') ? 'ofertantes' : 'demandantes';
    $stmt = $conexion->prepare("SELECT id, first_name FROM $tabla WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user) {
        $_SESSION['msg'] = "Si el correo existe, recibirás un enlace de restablecimiento.";
        header("Location: forgot_password.php");
        exit;
    }

    // Generar token seguro
    $token = bin2hex(random_bytes(32));
    $stmt = $conexion->prepare("UPDATE $tabla SET token = :token WHERE id = :id");
    $stmt->execute([':token' => $token, ':id' => $user['id']]);

    // Enviar correo con PHPMailer
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->SMTPDebug = 0;
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'sevivive082@gmail.com';
    $mail->Password = 'qrmxtvsz zvue uenn';    // tu contraseña de aplicación
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('no-reply@sevivive.com', 'Sevivive');
    $mail->addAddress($email, $user['first_name']);

    $mail->isHTML(true);
    $mail->Subject = 'Restablece tu contraseña - Sevivive';
    $resetLink = "http://localhost/TFG.-%20Sevivive/back/reset_password.php?token=$token&perfil=$perfil";

    $mail->Body = "
    <html>
    <body style='font-family:Arial,sans-serif;background:#f3f4f6;margin:0;padding:0;'>
      <div style='max-width:600px;margin:30px auto;background:#fff;padding:20px;border-radius:12px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.1);'>
        <h2>Hola {$user['first_name']},</h2>
        <p>Hemos recibido una solicitud para restablecer tu contraseña.</p>
        <p>Haz clic en el siguiente botón para establecer una nueva contraseña:</p>
        <a href='$resetLink' style='display:inline-block;padding:12px 20px;background:#3b82f6;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;margin-top:20px;'>Restablecer contraseña</a>
        <p>Si no solicitaste esto, ignora este mensaje.</p>
      </div>
    </body>
    </html>";

    $mail->send();

    $_SESSION['msg'] = "Si el correo existe, recibirás un enlace de restablecimiento.";
    header("Location: forgot_password.php");
    exit;

} catch (Exception $e) {
    die("Error al enviar correo: " . $e->getMessage());
}
?>
