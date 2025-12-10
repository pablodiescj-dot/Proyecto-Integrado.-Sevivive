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
$passAdmin = $_POST['password'] ?? '';

if (!$nombre || !$apellido || !$email || !$passAdmin) {
    header("Location: ../login_admin/dashboard_admin.php?error_admin=datos");
    exit;
}

// Hashear la contraseña
$hash = password_hash($passAdmin, PASSWORD_BCRYPT);

// Conectar a la BBDD
$conexion = conectarPDO($host, $user, $password, $bbdd);

$sql = "
    INSERT INTO administradores
    (first_name, surname, email, password_, activo)
    VALUES (:n, :a, :e, :p, 1)
";

$stmt = $conexion->prepare($sql);

try {
    $stmt->execute([
        ':n' => $nombre,
        ':a' => $apellido,
        ':e' => $email,
        ':p' => $hash
    ]);
    // Redirigir con éxito
    header("Location: ../login_admin/dashboard_admin.php?success_admin=1");
    exit;

} catch (PDOException $e) {
    // Código 23000 = violación de constraint (duplicado)
    if ($e->getCode() == 23000) {
        header("Location: ../login_admin/dashboard_admin.php?error_admin=duplicado");
        exit;
    } else {
        // Otros errores de base de datos
        header("Location: ../login_admin/dashboard_admin.php?error_admin=db");
        exit;
    }
}
