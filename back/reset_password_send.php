<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['token']) || empty($_POST['perfil'])){
    die("Solicitud inválida.");
}

$token = $_POST['token'];
$perfil = $_POST['perfil'];
$newPassword = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

if($newPassword !== $password_confirm){
    $_SESSION['msg'] = "Las contraseñas no coinciden.";
    header("Location: reset_password.php?token=$token&perfil=$perfil");
    exit;
}

try {
    // Conexión a la base de datos
    $conexion = conectarPDO($host, $user, $password, $bbdd); // <-- usa $passwordDB, no $newPassword

    $tabla = ($perfil === 'ofertante') ? 'ofertantes' : 'demandantes';

    $stmt = $conexion->prepare("SELECT id FROM $tabla WHERE token = :token");
    $stmt->execute([':token'=>$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user){
        die("Token inválido o expirado.");
    }

    // Guardar nueva contraseña
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("UPDATE $tabla SET password_ = :password, token = '' WHERE id = :id");
    $stmt->execute([':password'=>$hash, ':id'=>$user['id']]);

    $_SESSION['msg'] = "Contraseña restablecida correctamente.";
    header("Location: ../login_estandar/login.php");
    exit;

} catch(PDOException $e){
    die("Error: " . $e->getMessage());
}
?>
