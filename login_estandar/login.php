<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

// Array de mensajes de error
$errorParam = $_GET['error'] ?? '';
$errorMessages = [
    'datos'        => 'Por favor, rellena todos los campos.',
    'perfil'       => 'Selecciona un perfil válido.',
    'credenciales' => 'Correo o contraseña incorrectos.',
    'inactivo'     => 'Tu cuenta está inactiva. Contacta con soporte.',
    'bd'           => 'Error de base de datos. Intenta más tarde.',
];

$serverErrorMsg = $errorMessages[$errorParam] ?? '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
  <title>Login | Sevivive</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-50">

  <!-- NAVBAR -->
  <nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-blue-600">SEVIVIVE</h1>
    <div class="space-x-4">
      <a href="../index.php" class="text-gray-600 hover:text-blue-600">Inicio</a>
      <a href="contacto.php" class="text-gray-600 hover:text-blue-600">Contacto</a>
    </div>
  </nav>

  <!-- Login Card -->
  <section class="min-h-[60vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
      <h2 class="text-2xl font-semibold text-gray-800 mb-2 text-center">Iniciar sesión</h2>
      <p class="text-sm text-gray-500 mb-6 text-center">Accede a tu cuenta para gestionar tus actividades</p>

      <form id="loginForm" action="../back/acceso.php" method="post" novalidate>
        <!-- Perfil -->
        <label for="perfil" class="block text-sm font-medium text-gray-700 mb-1">Acceder como</label>
        <select id="perfil" name="perfil" required
          class="w-full px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 mb-3">
          <option value="">-- Selecciona un perfil --</option>
          <option value="ofertante">Ofertante</option>
          <option value="demandante">Demandante</option>
        </select>

        <!-- Email / Usuario -->
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico o usuario</label>
        <input id="email" name="email" type="text" required
          class="w-full px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 mb-3"
          placeholder="tucorreo@ejemplo.com o tu_usuario" aria-describedby="emailHelp" />

        <!-- Password -->
        <div class="relative">
          <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
          <input id="password" name="password" type="password" required
            class="w-full px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
            placeholder="********" aria-describedby="pwdHelp" />
          <button type="button" id="togglePwd"
            class="absolute right-2 top-9 text-sm text-gray-500 hover:text-gray-700 focus:outline-none"
            aria-label="Mostrar contraseña">mostrar</button>
        </div>

        <!-- Recordar + enlace recuperación -->
        <div class="flex items-center justify-between mt-3 mb-4">
          <label class="inline-flex items-center text-sm text-gray-600">
            <input type="checkbox" name="remember"
              class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
            <span class="ml-2">Recuérdame</span>
          </label>
          <a href="../back/forgot_password.php" class="text-sm text-blue-600 hover:underline">¿Olvidaste la contraseña?</a>
        </div>

        <!-- Mensajes de error -->
        <div id="errorMsg" class="text-sm text-red-600 mb-3 hidden" role="alert"></div>
        <?php if ($serverErrorMsg): ?>
          <div id="serverErrorMsg" class="text-sm text-red-600 mb-3" role="alert">
            <?= htmlspecialchars($serverErrorMsg) ?>
          </div>
        <?php endif; ?>

        <button type="submit"
          class="w-full py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
          Entrar
        </button>
      </form>

      <p class="text-sm text-gray-600 mt-4 text-center">
        ¿No eres usuario?
        <a href="registro.php" class="text-blue-600 font-medium hover:underline">¡Regístrate!</a>
      </p>
    </div>
  </section>

  <!-- Script: toggle pwd + validación básica -->
  <script>
    $(function () {
      // Toggle password visibility
      $('#togglePwd').on('click', function () {
        const $pwd = $('#password');
        if ($pwd.attr('type') === 'password') {
          $pwd.attr('type', 'text');
          $(this).text('ocultar').attr('aria-label', 'Ocultar contraseña');
        } else {
          $pwd.attr('type', 'password');
          $(this).text('mostrar').attr('aria-label', 'Mostrar contraseña');
        }
      });

      // Validación del lado cliente
      $('#loginForm').on('submit', function (e) {
        $('#errorMsg').hide().text('');
        const emailVal = $('#email').val().trim();
        const pwdVal = $('#password').val().trim();
        const perfilVal = $('#perfil').val();

        if (!emailVal) {
          e.preventDefault();
          $('#errorMsg').text('Por favor, introduce tu correo electrónico o usuario.').show();
          $('#email').focus();
          return false;
        }
        if (!pwdVal) {
          e.preventDefault();
          $('#errorMsg').text('Por favor, introduce tu contraseña.').show();
          $('#password').focus();
          return false;
        }
        if (!perfilVal) {
          e.preventDefault();
          $('#errorMsg').text('Selecciona si accedes como ofertante o demandante.').show();
          $('#perfil').focus();
          return false;
        }

        return true;
      });
    });
  </script>

</body>
</html>
