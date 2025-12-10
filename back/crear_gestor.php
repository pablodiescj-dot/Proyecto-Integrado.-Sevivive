<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 1) {
    header("Location: login.php");
    exit;
}

// Datos del formulario
$nombre   = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$email    = trim($_POST['email'] ?? '');
$passGestor = $_POST['password'] ?? '';

if (!$nombre || !$apellido || !$email || !$passGestor) {
    header("Location: ../login_admin/dashboard_admin.php?error=datos");
    exit;
}

$hash = password_hash($passGestor, PASSWORD_BCRYPT);
$conexion = conectarPDO($host, $user, $password, $bbdd);

$sql = "
    INSERT INTO gestores
    (first_name, surname, email, password_, activo, creado_por_admin)
    VALUES (:n, :a, :e, :p, 1, :admin)
";

$stmt = $conexion->prepare($sql);

try {
    $stmt->execute([
        ':n' => $nombre,
        ':a' => $apellido,
        ':e' => $email,
        ':p' => $hash,
        ':admin' => $_SESSION['id_admin']
    ]);
    header("Location: ../login_admin/dashboard_admin.php?success=1");
    exit;

} catch (PDOException $e) {
    // Si es error de duplicado de email
    if ($e->getCode() == 23000) {
        header("Location: ../login_admin/dashboard_admin.php?error=duplicado");
        exit;
    } else {
        // Otros errores de base de datos
        header("Location: ../login_admin/dashboard_admin.php?error=db");
        exit;
    }
}
