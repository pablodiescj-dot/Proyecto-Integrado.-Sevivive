<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 1) {
    header("Location: login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$conexion = conectarPDO($host, $user, $password, $bbdd);

$stmt = $conexion->prepare(
    "SELECT * FROM gestores WHERE id = :id"
);
$stmt->execute([':id' => $id]);
$gestor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$gestor) {
    header("Location: dashboard_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar gestor</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<form method="POST" action="editar_gestor_guardar.php"
      class="bg-white p-6 rounded shadow max-w-md mx-auto">

<h2 class="text-xl font-bold mb-4">Editar gestor</h2>

<input type="hidden" name="id" value="<?= $gestor['id'] ?>">

<input name="nombre" value="<?= htmlspecialchars($gestor['first_name']) ?>"
       class="w-full p-2 border rounded mb-2">

<input name="apellido" value="<?= htmlspecialchars($gestor['surname']) ?>"
       class="w-full p-2 border rounded mb-2">

<input name="email" value="<?= htmlspecialchars($gestor['email']) ?>"
       class="w-full p-2 border rounded mb-4">

<button class="w-full bg-blue-600 text-white py-2 rounded">
Guardar cambios
</button>

</form>
</body>
</html>
