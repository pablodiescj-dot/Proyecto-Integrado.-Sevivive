<?php
session_name("sesion-privada");
session_start();

// Limpiar todas las variables de sesión
$_SESSION = [];

// Destruir cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Redirigir al index
header("Location: ../Index.php");
exit;
?>