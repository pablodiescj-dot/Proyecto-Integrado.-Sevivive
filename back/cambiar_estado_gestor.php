<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 1) {
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$accion = $_GET['accion'] ?? ''; // 'desactivar' o 'reactivar'

if (!$id || !in_array($accion, ['desactivar', 'reactivar'])) {
    header("Location: ../login_admin/dashboard_admin.php");
    exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);
$activo = $accion === 'reactivar' ? 1 : 0;

$stmt = $conexion->prepare("UPDATE gestores SET activo = :activo WHERE id = :id");
$stmt->execute([':activo' => $activo, ':id' => $id]);

header("Location: ../login_admin/dashboard_admin.php");
exit;
