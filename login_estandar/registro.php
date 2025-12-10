<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

$error = "";

if (isset($_GET["error"])) {
  if ($_GET["error"] === "email") {
    $error = "El correo electrónico ya está registrado.";
  }

  if ($_GET["error"] === "password") {
    $error = "Las contraseñas no coinciden.";
  }

  if ($_GET["error"] === "campos") {
    $error = "Todos los campos son obligatorios.";
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro | Sevivive</title>
  <link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-50">

  <!-- NAVBAR -->
  <nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-blue-600">SEVIVIVE</h1>
    <div class="space-x-4">
      <a href="index.php" class="text-gray-600 hover:text-blue-600">Inicio</a>
      <a href="acceso.php" class="text-gray-600 hover:text-blue-600">Iniciar sesión</a>
    </div>
  </nav>

  <!-- Registro Card -->
  <section class="min-h-[60vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">

      <h2 class="text-2xl font-semibold text-gray-800 mb-2 text-center">Crear una cuenta</h2>
      <p class="text-sm text-gray-500 mb-6 text-center">Completa los siguientes datos para registrarte</p>

      <form id="registerForm" action="../back/registro.php" method="post" novalidate>

        <!-- Tipo de perfil -->
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de usuario</label>
        <select id="perfil" name="perfil"
          class="w-full px-4 py-2 mb-4 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
          required>
          <option value="" disabled selected>Seleccione una acción</option>>
          <option value="ofertante">Ofertante</option>
          <option value="demandante">Demandante</option>
        </select>

        <!-- Nombre -->
        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
        <input type="text" name="nombre" required
          class="w-full px-4 py-2 mb-3 border border-gray-200 rounded-lg shadow-sm focus:ring-blue-300 focus:ring-2">

        <!-- Apellidos -->
        <label class="block text-sm font-medium text-gray-700 mb-1">Apellidos</label>
        <input type="text" name="apellidos" required
          class="w-full px-4 py-2 mb-3 border border-gray-200 rounded-lg shadow-sm focus:ring-blue-300 focus:ring-2">

        <!-- Email -->
        <label class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
        <input type="email" name="email" required
          class="w-full px-4 py-2 mb-3 border border-gray-200 rounded-lg shadow-sm focus:ring-blue-300 focus:ring-2">

        <!-- Teléfono (solo ofertantes, ejemplo de campo dinámico) -->
        <div id="campoTelefono" class="hidden">
          <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
          <input type="text" name="telefono"
            class="w-full px-4 py-2 mb-3 border border-gray-200 rounded-lg shadow-sm focus:ring-blue-300 focus:ring-2">
        </div>

        <!-- Dirección (solo demandantes, ejemplo) -->
        <div id="campoDireccion" class="hidden">
          <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
          <input type="text" name="direccion"
            class="w-full px-4 py-2 mb-3 border border-gray-200 rounded-lg shadow-sm focus:ring-blue-300 focus:ring-2">
        </div>

        <!-- Password -->
        <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
        <input type="password" name="password" id="password" required
          class="w-full px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:ring-blue-300 focus:ring-2 mb-3">

        <!-- Confirm Password -->
        <label class="block text-sm font-medium text-gray-700 mb-1">Repite la contraseña</label>
        <input type="password" name="password2" id="password2" required
          class="w-full px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:ring-blue-300 focus:ring-2 mb-3">

        <!-- Error -->
        <?php if ($error): ?>
          <div class="text-sm text-red-600 mb-3">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <button type="submit"
          class="w-full py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
          Registrarme
        </button>
      </form>

      <p class="text-sm text-gray-600 mt-4 text-center">
        ¿Ya tienes cuenta?
        <a href="acceso.php" class="text-blue-600 font-medium hover:underline">Inicia sesión</a>
      </p>

    </div>
  </section>

  <script>
    $(function () {
      // Mostrar/ocultar campos dinámicos
      $('#perfil').on('change', function () {
        const val = $(this).val();
        // Teléfono solo ofertantes
        $('#campoTelefono').toggleClass("hidden", val !== "ofertante");
        // Dirección para OFERTANTE y DEMANDANTE
        $('#campoDireccion').toggleClass("hidden", val === "");
      });
      // Validaciones básicas
      $('#registerForm').on('submit', function (e) {
        $('#errorMsg').hide().text('');

        const pass = $('#password').val();
        const pass2 = $('#password2').val();

        if (pass !== pass2) {
          e.preventDefault();
          $('#errorMsg').text('Las contraseñas no coinciden.').show();
          return false;
        }
      });
    });
  </script>

</body>

</html>