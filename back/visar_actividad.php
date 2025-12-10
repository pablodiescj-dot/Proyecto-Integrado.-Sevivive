<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

// Solo admin o gestores
if (empty($_SESSION['role_admin']) || !in_array($_SESSION['role_admin'], [1,2])) {
    header("Location: ../Index.php");
    exit;
}

// Comprobar parámetro id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $redirect = $_GET['from'] === 'gestor' ? '../login_admin/dashboard_gestor.php' : '../login_admin/dashboard_admin.php';
    header("Location: {$redirect}?visado=error");
    exit;
}

$idActividad = (int) $_GET['id'];

$conexion = conectarPDO($host, $user, $password, $bbdd);

// Actualizar actividad como visada
$sql = "UPDATE actividades 
        SET visada = 1, 
            visada_por = :id_admin, 
            fecha_visado = NOW() 
        WHERE id = :id";

$stmt = $conexion->prepare($sql);
$result = $stmt->execute([
    ':id' => $idActividad,
    ':id_admin' => $_SESSION['id_admin'] // tanto admin como gestor pueden visar
]);

// Obtener datos del ofertante
$stmtUser = $conexion->prepare("SELECT first_name, email FROM ofertantes WHERE id = (SELECT id_ofertante FROM actividades WHERE id = :id)");
$stmtUser->execute([':id' => $idActividad]);
$ofertante = $stmtUser->fetch(PDO::FETCH_ASSOC);

if ($ofertante) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sevivive082@gmail.com';
        $mail->Password = 'qrmxtvsz zvue uenn';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('no-reply@sevivive.com', 'Sevivive');
        $mail->addAddress($ofertante['email'], $ofertante['first_name']);
        $mail->isHTML(true);
        $mail->Subject = 'Tu actividad ha sido visada ✅';

        $mail->Body = "
        <html>
        <body style='font-family:Arial,sans-serif;background:#f3f4f6;margin:0;padding:0;'>
            <div style='max-width:600px;margin:30px auto;background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);'>
                <h2>Hola " . htmlspecialchars($ofertante['first_name']) . "!</h2>
                <p>Tu actividad ha sido revisada y <strong>aprobada</strong> por un administrador.</p>
                <p>Ya puedes verla en el dashboard.</p>
            </div>
        </body>
        </html>";

        $mail->send();
    } catch (Exception $e) {
        // Opcional: guardar error en sesión para mostrar mensaje en dashboard
        $_SESSION['msg_error'] = "No se pudo notificar al ofertante: " . $mail->ErrorInfo;
    }
}


// Redirección según origen
$redirect = $_GET['from'] === 'gestor' ? '../login_admin/dashboard_gestor.php' : '../login_admin/dashboard_admin.php';

if ($result) {
    header("Location: {$redirect}?visado=ok");
} else {
    header("Location: {$redirect}?visado=error");
}
exit;
?>
