<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../public/login.php");
    exit;
}

$email = $_POST['email'] ?? null;
$passwordForm = $_POST['password'] ?? null;
$perfil = $_POST['perfil'] ?? null;

// ✅ Validación mínima
if (!$email || !$passwordForm || !$perfil) {
    header("Location: ../login_estandar/login.php?error=datos");
    exit;
}

// ✅ Determinar tabla y rol
if ($perfil === "ofertante") {
    $tabla = "ofertantes";
    $rolNumerico = 4;
    $rolTexto = "ofertante";
} elseif ($perfil === "demandante") {
    $tabla = "demandantes";
    $rolNumerico = 3;
    $rolTexto = "demandante";
} else {
    header("Location: ../login_estandar/login.php?error=perfil");
    exit;
}

try {
    $conexion = conectarPDO($host, $user, $password, $bbdd);

    $sql = "
        SELECT *
        FROM $tabla
        WHERE email = :email
        LIMIT 1
    ";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([":email" => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || !password_verify($passwordForm, $usuario['password_'])) {
        header("Location: ../login_estandar/login.php?error=credenciales");
        exit;
    }

    if ((int) $usuario['activo'] !== 1) {
        header("Location: ../login_estandar/login.php?error=inactivo");
        exit;
    }

    // ✅ SESIÓN GLOBAL (CLAVE)
    session_name("sesion-privada");
    session_set_cookie_params(["path" => "/"]);
    session_start();

    $_SESSION['id_usuario'] = $usuario['id']; // 👈 ESTA LÍNEA ES LA QUE FALTA
    $_SESSION['email'] = $usuario['email'];
    $_SESSION['nombre'] = $usuario['first_name'];
    $_SESSION['role'] = $rolNumerico;
    $_SESSION['role_text'] = $rolTexto;
    $_SESSION['perfil'] = $perfil;
    $_SESSION['profile_image'] = $usuario['profile_image']; 

    header("Location: ../Index.php");
    exit;

} catch (PDOException $e) {
    header("Location: ../login_estandar/login.php?error=bd");
    exit;
}
