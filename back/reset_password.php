<?php
session_start();
$token = $_GET['token'] ?? '';
$perfil = $_GET['perfil'] ?? '';

if(!$token || !$perfil){
    die("Enlace inválido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restablecer contraseña | Sevivive</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50">

<section class="min-h-[60vh] flex items-center justify-center px-4 py-12">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
    <h2 class="text-2xl font-semibold text-gray-800 mb-2 text-center">Nueva contraseña</h2>
    <p class="text-sm text-gray-500 mb-6 text-center">Introduce y confirma tu nueva contraseña.</p>

    <form action="reset_password_send.php" method="post" class="space-y-3">
      <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
      <input type="hidden" name="perfil" value="<?= htmlspecialchars($perfil) ?>">

      <label class="block text-sm font-medium text-gray-700">Nueva contraseña</label>
      <input type="password" name="password" required
        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 mb-3" />

      <label class="block text-sm font-medium text-gray-700">Confirmar contraseña</label>
      <input type="password" name="password_confirm" required
        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 mb-3" />

      <button type="submit" class="w-full py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700">
        Restablecer contraseña
      </button>
    </form>
  </div>
</section>

</body>
</html>
