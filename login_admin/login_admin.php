<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php"); // tu formulario de login
    exit;
}

$email = $_POST['email'] ?? null;
$passwordForm = $_POST['password'] ?? null;

if (!$email || !$passwordForm) {
    header("Location: login.php?error=datos");
    exit;
}

try {
    $conexion = conectarPDO($host, $user, $password, $bbdd);

    // UNION de admins y gestores: mismas columnas
    $sql = "
        SELECT id, first_name, surname, email, password_, role_, token, fecha_creacion, activo, 'admin' AS role_texto
        FROM administradores
        WHERE email = :email

        UNION ALL

        SELECT id, first_name, surname, email, password_, role_, token, fecha_creacion, activo, 'gestor' AS role_texto
        FROM gestores
        WHERE email = :email
    ";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([":email" => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || !password_verify($passwordForm, $usuario['password_'])) {
        header("Location: login.php?error=credenciales");
        exit;
    }

    if ((int)$usuario['activo'] !== 1) {
        header("Location: login.php?error=inactivo");
        exit;
    }

    // SESIÓN GLOBAL ADMIN/GESTOR
    session_name("sesion-admin");
    session_set_cookie_params(["path" => "/"]);
    session_start();

    $_SESSION['id_admin'] = $usuario['id'];
    $_SESSION['nombre_admin'] = $usuario['first_name'];
    $_SESSION['email_admin'] = $usuario['email'];
    $_SESSION['role_admin'] = $usuario['role_']; // 1=Admin, 2=Gestor
    $_SESSION['role_text_admin'] = $usuario['role_texto'];

    // Redirigir según rol
    if ($usuario['role_texto'] === 'admin') {
        header("Location: dashboard_admin.php");
    } else { // gestor
        header("Location: dashboard_gestor.php");
    }
    exit;

} catch (PDOException $e) {
    // Puedes registrar $e->getMessage() para debug
    header("Location: login.php?error=bd");
    exit;
}
?>
