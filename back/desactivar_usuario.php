<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id_usuario']) || empty($_POST['tipo']) || empty($_POST['accion'])) {
    header("Location: ../login_admin/dashboard_admin.php");
    exit;
}

$id_usuario = (int) $_POST['id_usuario'];
$tipo = $_POST['tipo']; // 'ofertante' o 'demandante'
$accion = $_POST['accion']; // 'desactivar' o 'reactivar'
$motivo = trim($_POST['motivo'] ?? '');

try {
    $conexion = conectarPDO($host, $user, $password, $bbdd);
    $tabla = ($tipo === 'ofertante') ? 'ofertantes' : 'demandantes';

    // Obtener datos del usuario
    $stmt = $conexion->prepare("SELECT first_name, email FROM $tabla WHERE id = :id");
    $stmt->execute([':id' => $id_usuario]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $_SESSION['msg_error'] = "Usuario no encontrado.";
        header("Location: ../login_admin/dashboard_admin.php");
        exit;
    }

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->SMTPDebug = 0;
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'sevivive082@gmail.com';
    $mail->Password = 'qrmxtvsz zvue uenn'; // contraseña de aplicación
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('no-reply@sevivive.com', 'Sevivive');
    $mail->addAddress($usuario['email'], $usuario['first_name']);
    $mail->isHTML(true);

    if ($accion === 'desactivar') {
        if (empty($motivo)) {
            $_SESSION['msg_error'] = "Debe proporcionar un motivo para desactivar.";
            header("Location: ../login_admin/dashboard_admin.php");
            exit;
        }

        $stmt = $conexion->prepare("UPDATE $tabla SET activo = 0 WHERE id = :id");
        $stmt->execute([':id' => $id_usuario]);

        $mail->Subject = 'Tu cuenta ha sido desactivada - Sevivive';
        $mail->Body = "
        <html>
        <body style='font-family:Arial,sans-serif;background:#f3f4f6;margin:0;padding:0;'>
          <div style='max-width:600px;margin:30px auto;background:#fff;padding:20px;border-radius:12px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.1);'>
            <h2>Hola {$usuario['first_name']},</h2>
            <p>Tu cuenta en Sevivive ha sido desactivada por el siguiente motivo:</p>
            <p style='font-weight:bold;color:#e11d48;'>{$motivo}</p>
            <p>Si crees que esto es un error, contacta con el soporte.</p>
          </div>
        </body>
        </html>";

        $_SESSION['msg_success'] = "Usuario desactivado y notificado correctamente.";

    } elseif ($accion === 'reactivar') {
        $stmt = $conexion->prepare("UPDATE $tabla SET activo = 1 WHERE id = :id");
        $stmt->execute([':id' => $id_usuario]);

        $mail->Subject = 'Tu cuenta ha sido reactivada - Sevivive';
        $mail->Body = "
        <html>
        <body style='font-family:Arial,sans-serif;background:#f3f4f6;margin:0;padding:0;'>
          <div style='max-width:600px;margin:30px auto;background:#fff;padding:20px;border-radius:12px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.1);'>
            <h2>Hola {$usuario['first_name']},</h2>
            <p>¡Tu cuenta en Sevivive ha sido reactivada! Ya puedes iniciar sesión normalmente.</p>
            <p>Gracias por seguir con nosotros.</p>
          </div>
        </body>
        </html>";

        $_SESSION['msg_success'] = "Usuario reactivado y notificado correctamente.";
    }

    $mail->send();
    header("Location: ../login_admin/dashboard_admin.php");
    exit;

} catch (Exception $e) {
    $_SESSION['msg_error'] = "Error: " . $e->getMessage();
    header("Location: ../login_admin/dashboard_admin.php");
    exit;
}
