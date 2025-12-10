<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

// Solo admins o gestores
if (!isset($_SESSION['role_admin']) || ($_SESSION['role_admin'] != 1 && $_SESSION['role_admin'] != 2)) {
    header("Location: login.php");
    exit;
}

// ID de la actividad
$idActividad = (int) ($_GET['id'] ?? 0);
if (!$idActividad) {
    header("Location: ../login_estandar/dashboard_admin.php");
    exit;
}

// Sección opcional a mostrar al volver
$section = $_GET['section'] ?? '';

try {
    $conexion = conectarPDO($host, $user, $password, $bbdd);

    // Obtener imagen de la actividad
    $stmt = $conexion->prepare("SELECT image FROM actividades WHERE id = :id");
    $stmt->execute([':id' => $idActividad]);
    $actividad = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($actividad) {
        // Eliminar imagen física si existe
        if (!empty($actividad['image']) && file_exists("../" . $actividad['image'])) {
            unlink("../" . $actividad['image']);
        }

        // Eliminar la actividad
        $stmt = $conexion->prepare("DELETE FROM actividades WHERE id = :id");
        $stmt->execute([':id' => $idActividad]);
    }

    // Redirigir al dashboard con la sección opcional
    header("Location: ../login_estandar/dashboard_admin.php");
    exit;

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
