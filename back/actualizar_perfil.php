<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-privada");
session_start();

if (empty($_SESSION['email']) || empty($_SESSION['role'])) {
  header("Location: ../login_estandar/login.php");
  exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);

$tabla = ($_SESSION["role"] == 4) ? "ofertantes" : "demandantes";

$sql = "
  UPDATE $tabla
  SET first_name = ?, surname = ?, address_ = ?
  WHERE email = ?
";

$stmt = $conexion->prepare($sql);
$stmt->execute([
  $_POST['first_name'],
  $_POST['surname'],
  $_POST['address_'],
  $_SESSION['email']
]);

header("Location: ../Perfil.php");
exit;
