<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 1) {
    exit;
}

$id       = (int)($_POST['id'] ?? 0);
$nombre   = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$email    = trim($_POST['email'] ?? '');

if (!$id || !$nombre || !$apellido || !$email) {
    header("Location: ../login_admin/dashboard_admin.php?error=datos");
    exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);

try {
    $stmt = $conexion->prepare("
        UPDATE gestores 
        SET first_name = :n, surname = :a, email = :e
        WHERE id = :id
    ");
    $stmt->execute([
        ':n' => $nombre,
        ':a' => $apellido,
        ':e' => $email,
        ':id' => $id
    ]);

    header("Location: ../login_admin/dashboard_admin.php?success=edit");
    exit;

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        header("Location: ../login_admin/dashboard_admin.php?error=duplicado");
        exit;
    } else {
        header("Location: ../login_admin/dashboard_admin.php?error=db");
        exit;
    }
}
