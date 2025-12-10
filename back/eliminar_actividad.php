<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-privada");
session_start();

// Solo ofertantes
if (empty($_SESSION['role']) || $_SESSION['role'] != 4) {
    header("Location: ../index.php");
    exit;
}

if (empty($_GET['id'])) {
    header("Location: ../Perfil.php");
    exit;
}

$idActividad = (int)$_GET['id'];
$idOfertante = $_SESSION['id_usuario'];

try {
    $conexion = conectarPDO($host, $user, $password, $bbdd);

    // Verificar que la actividad pertenece al ofertante
    $stmt = $conexion->prepare("SELECT image FROM actividades WHERE id = :id AND id_ofertante = :id_ofertante");
    $stmt->execute([
        ':id' => $idActividad,
        ':id_ofertante' => $idOfertante
    ]);
    $actividad = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$actividad) {
        header("Location: ../Perfil.php");
        exit;
    }

    // Eliminar imagen física si existe
    if (!empty($actividad['image']) && file_exists("../" . $actividad['image'])) {
        unlink("../" . $actividad['image']);
    }

    // Eliminar la actividad
    $stmt = $conexion->prepare("DELETE FROM actividades WHERE id = :id AND id_ofertante = :id_ofertante");
    $stmt->execute([
        ':id' => $idActividad,
        ':id_ofertante' => $idOfertante
    ]);

    header("Location: ../Perfil.php");
    exit;

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
