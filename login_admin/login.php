<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

$errorParam = $_GET['error'] ?? '';
$errorMessages = [
    'datos' => 'Por favor, rellena todos los campos.',
    'credenciales' => 'Usuario o contraseña incorrectos.',
    'inactivo' => 'Cuenta inactiva. Contacta con soporte.',
    'bd' => 'Error de base de datos. Intenta más tarde.',
];

$serverErrorMsg = $errorMessages[$errorParam] ?? '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Sevivive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-2 text-center">Acceso Administradores</h2>
        <p class="text-sm text-gray-500 mb-6 text-center">Introduce tus credenciales para gestionar la web</p>

        <form id="adminLoginForm" action="login_admin.php" method="post" novalidate>
            <label for="usuario" class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
            <input type="text" id="email" name="email" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 mb-3"
                placeholder="Tu correo electrónico">

            <div class="relative">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="********">
                <button type="button" id="togglePwd"
                    class="absolute right-2 top-9 text-sm text-gray-500 hover:text-gray-700 focus:outline-none"
                    aria-label="Mostrar contraseña">mostrar</button>
            </div>

            <?php if ($serverErrorMsg): ?>
                <div class="text-sm text-red-600 mt-3 mb-3" role="alert">
                    <?= htmlspecialchars($serverErrorMsg) ?>
                </div>
            <?php endif; ?>

            <button type="submit"
                class="w-full py-3 mt-4 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Entrar
            </button>
        </form>

        <p class="text-sm text-gray-500 mt-4 text-center">
            Acceso restringido solo para administradores y gestores
        </p>
    </div>

    <script>
        $(function () {
            // Toggle password visibility
            $('#togglePwd').on('click', function () {
                const $pwd = $('#password');
                if ($pwd.attr('type') === 'password') {
                    $pwd.attr('type', 'text');
                    $(this).text('ocultar');
                } else {
                    $pwd.attr('type', 'password');
                    $(this).text('mostrar');
                }
            });

            // Validación básica
            $('#adminLoginForm').on('submit', function (e) {
                const userVal = $('#usuario').val().trim();
                const pwdVal = $('#password').val().trim();
                if (!userVal) {
                    e.preventDefault();
                    alert('Introduce tu usuario.');
                    $('#usuario').focus();
                }
                if (!pwdVal) {
                    e.preventDefault();
                    alert('Introduce tu contraseña.');
                    $('#password').focus();
                }
            });
        });
    </script>
</body>

</html>