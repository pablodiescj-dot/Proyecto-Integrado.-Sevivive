<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

// SOLO gestores
if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 2) {
    header("Location: login.php");
    exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);

// Actividades no visadas
$actividadesNoVisadas = $conexion
    ->query("SELECT a.id, a.name, a.type, a.date, a.price,
                    o.first_name, o.surname
             FROM actividades a
             LEFT JOIN ofertantes o ON a.id_ofertante = o.id
             WHERE a.visada = 0")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Gestor | Sevivive</title>
    <link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex min-h-screen">

<!-- SIDEBAR -->
<aside class="w-64 bg-blue-700 text-white flex flex-col">
    <div class="p-6 text-2xl font-bold border-b border-blue-600">
        Sevivive
    </div>

    <nav class="flex-1 p-4 space-y-2">
        <span class="block px-4 py-2 font-semibold text-blue-200">
            📋 Actividades
        </span>
    </nav>

    <div class="p-4 border-t border-blue-600">
        <a href="../back/logout_admin.php"
           class="block text-center bg-red-600 hover:bg-red-700 rounded py-2">
           Cerrar sesión
        </a>
    </div>
</aside>

<!-- CONTENIDO -->
<main class="flex-1 p-8">
    <h1 class="text-2xl font-bold mb-6">
        Bienvenido, <?= htmlspecialchars($_SESSION['nombre_admin']) ?>
    </h1>

    <section class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-semibold mb-4">
            Actividades pendientes de visado
        </h2>

        <?php if (!empty($actividadesNoVisadas)): ?>
            <table class="w-full table-fixed border-collapse">
                <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 w-16 text-left">ID</th>
                    <th class="p-2 w-1/3 text-left">Nombre</th>
                    <th class="p-2 w-1/4 text-left">Tipo</th>
                    <th class="p-2 w-1/4 text-left">Ofertante</th>
                    <th class="p-2 w-24 text-left">Fecha</th>
                    <th class="p-2 w-16 text-left">Precio</th>
                    <th class="p-2 w-32 text-left">Acciones</th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($actividadesNoVisadas as $act): ?>
                    <tr class="border-t">
                        <td class="p-2"><?= $act['id'] ?></td>
                        <td class="p-2"><?= htmlspecialchars($act['name']) ?></td>
                        <td class="p-2"><?= htmlspecialchars($act['type']) ?></td>
                        <td class="p-2">
                            <?= htmlspecialchars($act['first_name'].' '.$act['surname']) ?>
                        </td>
                        <td class="p-2"><?= $act['date'] ?></td>
                        <td class="p-2"><?= $act['price'] ?>€</td>
                        <td class="p-2 space-x-2">
                            <a href="../back/visar_actividad.php?id=<?= $act['id'] ?>&from=gestor"
                               onclick="return confirm('¿Visar esta actividad?')"
                               class="text-green-600 hover:underline">
                               Visar
                            </a>
                            <a href="../back/eliminar_actividad_back.php?id=<?= $act['id'] ?>"
                               onclick="return confirm('¿Eliminar actividad?')"
                               class="text-red-600 hover:underline">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="text-gray-500">
                ✅ No hay actividades pendientes.
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
