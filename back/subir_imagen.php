<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-privada");
session_start();

if (empty($_SESSION['email']) || empty($_FILES['imagen'])) {
  header("Location: ../Perfil.php");
  exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);

$tabla = ($_SESSION["role"] == 4) ? "ofertantes" : "demandantes";

$nombreArchivo = uniqid() . "_" . $_FILES['imagen']['name'];
$ruta = "../uploads/" . $nombreArchivo;

move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

$stmt = $conexion->prepare("
  UPDATE $tabla SET profile_image = ? WHERE email = ?
");
$stmt->execute([$nombreArchivo, $_SESSION['email']]);
$_SESSION['profile_image'] = $nombreArchivo;
header("Location: ../Perfil.php");
exit;
