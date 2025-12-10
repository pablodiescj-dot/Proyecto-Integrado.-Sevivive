<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-privada");
session_start();

$conexion = conectarPDO($host, $user, $password, $bbdd);

// Obtener id actividad desde POST o GET
$id_actividad = null;
if (isset($_POST['actividad_id'])) {
    $id_actividad = (int)$_POST['actividad_id'];
} elseif (isset($_GET['id'])) {
    $id_actividad = (int)$_GET['id'];
}

$isAjax = (
    !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
);

// Comprobaciones
if (empty($_SESSION['id_usuario'])) {
    $resp = ['success' => false, 'message' => 'Debes iniciar sesión'];
    if ($isAjax) { header('Content-Type: application/json'); echo json_encode($resp); exit; }
    header("Location: ../login_estandar/login.php");
    exit;
}

if (!$id_actividad) {
    $resp = ['success' => false, 'message' => 'Actividad no especificada'];
    if ($isAjax) { header('Content-Type: application/json'); echo json_encode($resp); exit; }
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
    exit;
}

$id_usuario = (int)$_SESSION['id_usuario'];

// Verificar actividad y plazas
$stmt = $conexion->prepare("SELECT total_seats, seats_filled FROM actividades WHERE id = :id");
$stmt->execute([':id' => $id_actividad]);
$actividad = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$actividad) {
    $resp = ['success' => false, 'message' => 'Actividad no encontrada'];
    if ($isAjax) { header('Content-Type: application/json'); echo json_encode($resp); exit; }
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
    exit;
}

if ($actividad['seats_filled'] >= $actividad['total_seats']) {
    $resp = ['success' => false, 'message' => 'No quedan plazas disponibles'];
    if ($isAjax) { header('Content-Type: application/json'); echo json_encode($resp); exit; }
    $_SESSION['mensaje_inscripcion'] = $resp['message'];
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
    exit;
}

// ¿ya inscrito?
$stmt = $conexion->prepare("SELECT COUNT(*) FROM inscripciones WHERE id_usuario = :u AND id_actividad = :a");
$stmt->execute([':u' => $id_usuario, ':a' => $id_actividad]);
if ($stmt->fetchColumn() > 0) {
    $resp = ['success' => false, 'message' => 'Ya estás inscrito'];
    if ($isAjax) { header('Content-Type: application/json'); echo json_encode($resp); exit; }
    $_SESSION['mensaje_inscripcion'] = $resp['message'];
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
    exit;
}

// Insertar inscripción (sin id_autoincrement asumido en tu tabla)
$stmt = $conexion->prepare("INSERT INTO inscripciones (id_usuario, id_actividad) VALUES (:u, :a)");
$stmt->execute([':u' => $id_usuario, ':a' => $id_actividad]);

// Actualizar plazas
$stmt = $conexion->prepare("UPDATE actividades SET seats_filled = seats_filled + 1 WHERE id = :id");
$stmt->execute([':id' => $id_actividad]);

// Mensaje éxito en sesión
$_SESSION['mensaje_inscripcion'] = "Te has inscrito correctamente";

$resp = ['success' => true, 'message' => 'Te has inscrito correctamente'];

if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode($resp);
    exit;
}

// Si no es AJAX, redirigir a la página que vino (actividad.php o index)
$redirect = $_SERVER['HTTP_REFERER'] ?? '../index.php';
header("Location: $redirect");
exit;
