<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-privada");
session_start();

// Seguridad
if (empty($_SESSION['id_usuario']) || empty($_POST['id_actividad'])) {
  header("Location: ../perfil.php");
  exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);

$idUsuario   = $_SESSION['id_usuario'];
$idActividad = (int)$_POST['id_actividad'];

// Eliminar inscripción
$stmt = $conexion->prepare("
  DELETE FROM inscripciones
  WHERE id_usuario = ? AND id_actividad = ?
");
$stmt->execute([$idUsuario, $idActividad]);

// ✅ Opcional: restar plaza ocupada
$conexion->prepare("
  UPDATE actividades
  SET seats_filled = GREATEST(seats_filled - 1, 0)
  WHERE id = ?
")->execute([$idActividad]);

header("Location: ../perfil.php");
exit;
