<?php
session_start();
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Olvidé mi contraseña | Sevivive</title>
<link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50">

<!-- NAVBAR ESTÁNDAR -->
<nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-blue-600">SEVIVIVE</h1>
  <div class="space-x-4">
    <a href="../index.php" class="text-gray-600 hover:text-blue-600">Inicio</a>
    <a href="../contacto.php" class="text-gray-600 hover:text-blue-600">Contacto</a>
    <a href="../login_estandar/login.php" class="text-gray-600 hover:text-blue-600 font-semibold">Iniciar sesión</a>
    <a href="../front/registro.php" class="text-gray-600 hover:text-blue-600 font-semibold">Registrarse</a>
  </div>
</nav>

<!-- SECCIÓN RESTABLECER CONTRASEÑA -->
<section class="min-h-[60vh] flex items-center justify-center px-4 py-12">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
    <h2 class="text-2xl font-semibold text-gray-800 mb-2 text-center">Restablecer contraseña</h2>
    <p class="text-sm text-gray-500 mb-6 text-center">Introduce tu correo y selecciona tu perfil para recibir un enlace de restablecimiento.</p>

    <?php if($msg): ?>
      <div class="mb-4 text-sm text-green-600 text-center"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form action="../back/forgot_password_send.php" method="post" class="space-y-3">
      <label for="perfil" class="block text-sm font-medium text-gray-700">Acceder como</label>
      <select id="perfil" name="perfil" required
        class="w-full px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 mb-3">
        <option value="">-- Selecciona un perfil --</option>
        <option value="ofertante">Ofertante</option>
        <option value="demandante">Demandante</option>
      </select>

      <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
      <input id="email" name="email" type="email" required
        class="w-full px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 mb-3"
        placeholder="tucorreo@ejemplo.com" />

      <button type="submit" class="w-full py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700">
        Enviar enlace
      </button>
    </form>

    <!-- Enlace para volver al login -->
    <p class="text-center text-sm text-gray-500 mt-4">
      <a href="../login_estandar/login.php" class="text-blue-600 hover:underline">&larr; Volver al inicio de sesión</a>
    </p>
  </div>
</section>

</body>
</html>
