<?php
// Nombre de la sesión según tu proyecto
session_name("sesion-admin");
session_start();

// Limpiar todas las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// Redirigir al login
header("Location: ../Index.php");
exit;
?>
