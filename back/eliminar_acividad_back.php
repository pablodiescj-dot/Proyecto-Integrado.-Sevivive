<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

// ✅ Seguridad: solo administradores
if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 1) {
    header("Location: ../login_admin/login.php");
    exit;
}

// ✅ Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../login_admin/dashboard_admin.php");
    exit;
}

$idActividad = (int) $_GET['id'];

try {
    $conexion = conectarPDO($host, $user, $password, $bbdd);

    // ✅ Eliminar actividad definitivamente
    $stmt = $conexion->prepare("DELETE FROM actividades WHERE id = ?");
    $stmt->execute([$idActividad]);

} catch (PDOException $e) {
    // En producción podrías loguear el error
}

// ✅ Redirección limpia (SIN parámetros)
header("Location: ../login_admin/dashboard_admin.php");
exit;
