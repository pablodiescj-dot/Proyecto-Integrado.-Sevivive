<?php
require_once "utiles/variables.php";
require_once "utiles/funciones.php";

session_name("sesion-privada");
session_start();

$conexion = conectarPDO($host, $user, $password, $bbdd);

// Traer solo tipos de actividades visadas
$stmt = $conexion->query("SELECT DISTINCT type FROM actividades WHERE visada = 1");
$tipos = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Sevivive | Actividades</title>
  <link rel="icon" href="images/logo/icono.ico" type="image/x-icon">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-50 min-h-screen">

  <!-- NAVBAR -->
  <nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-blue-600">SEVIVIVE</h1>
    <div class="flex items-center space-x-4">
      <a href="index.php" class="text-blue-600 font-semibold">Inicio</a>
      <?php if (!empty($_SESSION['nombre'])): ?>
        <a href="perfil.php" class="flex items-center space-x-2 group ml-6">
          <?php if (!empty($_SESSION['profile_image'])): ?>
            <img src="uploads/<?= htmlspecialchars($_SESSION['profile_image']) ?>"
              class="w-10 h-10 rounded-full object-cover border-2 border-blue-300 group-hover:scale-105 transition"
              alt="Foto de perfil">
          <?php else: ?>
            <div class="w-10 h-10 rounded-full bg-blue-600 text-white
                      flex items-center justify-center font-bold uppercase">
              <?= substr($_SESSION['nombre'], 0, 1) ?>
            </div>
          <?php endif; ?>
          <span class="text-gray-700 font-medium"><?= htmlspecialchars($_SESSION['nombre']) ?></span>
        </a>
        <a href="back/logout.php" class="text-red-500 font-semibold hover:text-red-700">Salir</a>
      <?php else: ?>
        <a href="login_estandar/login.php" class="text-blue-600 font-semibold">Login</a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- CONTENIDO -->
  <main class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-4 gap-6">

    <!-- PANEL LATERAL: FILTRO + BUSCADOR -->
    <aside class="bg-white rounded-xl shadow p-6 flex flex-col gap-6">
      <div>
        <h2 class="font-semibold text-lg mb-2">Filtrar por tipo</h2>
        <select id="tipo"
          class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
          <option value="">-- Todos --</option>
          <?php foreach ($tipos as $tipo): ?>
            <option value="<?= htmlspecialchars($tipo) ?>"><?= htmlspecialchars($tipo) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <h2 class="font-semibold text-lg mb-2">Buscar actividad</h2>
        <input type="text" id="busqueda" placeholder="Escribe el nombre..."
          class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
      </div>
    </aside>

    <!-- ACTIVIDADES -->
    <section id="contenedor-actividades" class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <!-- Se cargan dinámicamente vía AJAX -->
    </section>

  </main>

  <!-- MENSAJE INSCRIPCIÓN -->
  <?php if (!empty($_SESSION['mensaje_inscripcion'])): ?>
    <div class="max-w-3xl mx-auto mb-6 p-4 bg-green-100 text-green-800 rounded text-center shadow">
      <?= htmlspecialchars($_SESSION['mensaje_inscripcion']) ?>
    </div>
    <?php unset($_SESSION['mensaje_inscripcion']); ?>
  <?php endif; ?>

  <script>
    $(document).ready(function () {
      function cargarActividades(tipo = "", busqueda = "") {
        $.post("back/cargar_actividades.php", { tipo: tipo, busqueda: busqueda }, function (data) {
          $("#contenedor-actividades").html(data);
        });
      }
      $(document).keydown(function (e) {
        // Ctrl + Alt + A
        if (e.ctrlKey && e.altKey && e.key.toLowerCase() === 'a') {
          e.preventDefault();
          window.location.href = "login_admin/login.php";
        }
      });

      // Carga inicial
      cargarActividades();

      // Filtro por tipo
      $("#tipo").on("change", function () {
        cargarActividades($(this).val(), $("#busqueda").val());
      });

      // Filtro por búsqueda
      $("#busqueda").on("input", function () {
        cargarActividades($("#tipo").val(), $(this).val());
      });
    });
  </script>

</body>

</html>