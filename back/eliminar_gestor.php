<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 1) {
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$conexion = conectarPDO($host, $user, $password, $bbdd);

$stmt = $conexion->prepare(
    "UPDATE gestores SET activo = 0 WHERE id = :id"
);
$stmt->execute([':id' => $id]);

header("Location: ../login_admin/dashboard_admin.php");
exit;
