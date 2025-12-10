<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-admin");
session_start();

if (!isset($_SESSION['role_admin']) || $_SESSION['role_admin'] != 1) {
    header("Location: login.php");
    exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);

// Administradores
$admins = $conexion->query("SELECT id, first_name, surname, email, activo FROM administradores")->fetchAll(PDO::FETCH_ASSOC);

// Gestores
$gestores = $conexion->query("SELECT id, first_name, surname, email, activo FROM gestores")->fetchAll(PDO::FETCH_ASSOC);

// Ofertantes
$ofertantes = $conexion->query("SELECT id, first_name, surname, email, activo FROM ofertantes")->fetchAll(PDO::FETCH_ASSOC);

// Demandantes
$demandantes = $conexion->query("SELECT id, first_name, surname, email, activo FROM demandantes")->fetchAll(PDO::FETCH_ASSOC);

// Actividades
$actividadesNoVisadas = $conexion->query("
    SELECT a.id, a.name, a.type, a.date, a.price, o.first_name, o.surname
    FROM actividades a
    LEFT JOIN ofertantes o ON a.id_ofertante = o.id
    WHERE a.visada = 0
")->fetchAll(PDO::FETCH_ASSOC);

$actividadesVisadas = $conexion->query("SELECT id, name, type, date, price FROM actividades WHERE visada = 1")->fetchAll(PDO::FETCH_ASSOC);

// Mensajes de sesión
$msg_success = $_SESSION['msg_success'] ?? '';
$msg_error = $_SESSION['msg_error'] ?? '';
unset($_SESSION['msg_success'], $_SESSION['msg_error']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Sevivive</title>
    <link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-100 flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-700 text-white flex flex-col">
        <div class="p-6 text-2xl font-bold border-b border-blue-600">Sevivive</div>
        <nav class="flex-1 p-4 space-y-2">
            <button data-section="admins" class="menu-btn block w-full text-left px-4 py-2 hover:bg-blue-600 rounded">👤
                Administradores</button>
            <button data-section="gestores"
                class="menu-btn block w-full text-left px-4 py-2 hover:bg-blue-600 rounded">🧑‍💼 Gestores</button>
            <button data-section="ofertantes"
                class="menu-btn block w-full text-left px-4 py-2 hover:bg-blue-600 rounded">🏷️ Ofertantes</button>
            <button data-section="demandantes"
                class="menu-btn block w-full text-left px-4 py-2 hover:bg-blue-600 rounded">🙋 Demandantes</button>
            <button data-section="actividades"
                class="menu-btn block w-full text-left px-4 py-2 hover:bg-blue-600 rounded">⏳ Actividades sin
                visar</button>
            <button data-section="actividades-visadas"
                class="menu-btn block w-full text-left px-4 py-2 hover:bg-blue-600 rounded">✅ Actividades
                visadas</button>
        </nav>
        <div class="p-4 border-t border-blue-600">
            <a href="../back/logout_admin.php" class="block text-center bg-red-600 hover:bg-red-700 rounded py-2">Cerrar
                sesión</a>
        </div>
    </aside>

    <!-- CONTENIDO -->
    <main class="flex-1 p-8">
        <h1 class="text-2xl font-bold mb-6">Bienvenido, <?= htmlspecialchars($_SESSION['nombre_admin']) ?></h1>

        <!-- Mensajes -->
        <?php if ($msg_success): ?>
            <div class="mb-4 p-4 bg-green-200 text-green-800 rounded"><?= htmlspecialchars($msg_success) ?></div>
        <?php endif; ?>
        <?php if ($msg_error): ?>
            <div class="mb-4 p-4 bg-red-200 text-red-800 rounded"><?= htmlspecialchars($msg_error) ?></div>
        <?php endif; ?>

        <!-- ADMINISTRADORES -->
        <section id="section-admins" class="dashboard-section hidden">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Administradores</h2>
                <button class="bg-green-600 text-white px-3 py-1 rounded" id="btn-nuevo-admin">+ Nuevo</button>
            </div>
            <table class="w-full bg-white rounded shadow mb-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Nombre</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Activo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $a): ?>
                        <tr class="border-t">
                            <td class="p-2"><?= $a['id'] ?></td>
                            <td class="p-2"><?= htmlspecialchars($a['first_name'] . ' ' . $a['surname']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($a['email']) ?></td>
                            <td class="p-2"><?= (int) $a['activo'] ? 'Sí' : 'No' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <form id="form-nuevo-admin" action="../back/crear_admin.php" method="POST"
                class="bg-white p-4 rounded shadow max-w-md hidden">
                <h3 class="font-semibold mb-2">Crear administrador</h3>
                <input name="nombre" required class="w-full p-2 border rounded mb-2" placeholder="Nombre">
                <input name="apellido" required class="w-full p-2 border rounded mb-2" placeholder="Apellido">
                <input type="email" name="email" required class="w-full p-2 border rounded mb-2" placeholder="Email">
                <input type="password" name="password" required class="w-full p-2 border rounded mb-3"
                    placeholder="Contraseña">
                <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded">Crear</button>
            </form>
        </section>

        <!-- GESTORES -->
        <section id="section-gestores" class="dashboard-section hidden">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Gestores</h2>
                <button class="bg-green-600 text-white px-3 py-1 rounded" id="btn-nuevo-gestor">+ Nuevo</button>
            </div>
            <table class="w-full bg-white rounded shadow mb-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Nombre</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Activo</th>
                        <th class="p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gestores as $g): ?>
                        <?php $activo = (int) $g['activo']; ?>
                        <tr class="border-t">
                            <td class="p-2"><?= $g['id'] ?></td>
                            <td class="p-2"><?= htmlspecialchars($g['first_name'] . ' ' . $g['surname']) ?></td>
                            <td class="p-2 truncate"><?= htmlspecialchars($g['email']) ?></td>
                            <td class="p-2"><?= $activo ? 'Sí' : 'No' ?></td>
                            <td class="p-2 space-x-2">
                                <?php if ($activo): ?>
                                    <a href="../back/cambiar_estado_gestor.php?id=<?= $g['id'] ?>&accion=desactivar"
                                        onclick="return confirm('¿Desactivar gestor?')"
                                        class="text-red-600 hover:underline">Desactivar</a>
                                <?php else: ?>
                                    <a href="../back/cambiar_estado_gestor.php?id=<?= $g['id'] ?>&accion=reactivar"
                                        onclick="return confirm('¿Reactivar gestor?')"
                                        class="text-green-600 hover:underline">Reactivar</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <form id="form-nuevo-gestor" action="../back/crear_gestor.php" method="POST"
                class="bg-white p-4 rounded shadow max-w-md hidden">
                <h3 class="font-semibold mb-2">Crear gestor</h3>
                <input name="nombre" required class="w-full p-2 border rounded mb-2" placeholder="Nombre">
                <input name="apellido" required class="w-full p-2 border rounded mb-2" placeholder="Apellido">
                <input type="email" name="email" required class="w-full p-2 border rounded mb-2" placeholder="Email">
                <input type="password" name="password" required class="w-full p-2 border rounded mb-3"
                    placeholder="Contraseña">
                <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded">Crear</button>
            </form>
        </section>

        <!-- OFERTANTES -->
        <section id="section-ofertantes" class="dashboard-section hidden">
            <h2 class="text-xl font-semibold mb-2">Ofertantes</h2>
            <table class="w-full bg-white rounded shadow mb-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Nombre</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Activo</th>
                        <th class="p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ofertantes as $o): ?>
                        <?php $activo = (int) $o['activo']; ?>
                        <tr class="border-t">
                            <td class="p-2"><?= $o['id'] ?></td>
                            <td class="p-2"><?= htmlspecialchars($o['first_name'] . ' ' . $o['surname']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($o['email']) ?></td>
                            <td class="p-2"><?= $activo ? 'Sí' : 'No' ?></td>
                            <td class="p-2">
                                <?php if ($activo): ?>
                                    <button class="text-red-600 toggle-form"
                                        data-form="ofertante-<?= $o['id'] ?>">Desactivar</button>
                                <?php else: ?>
                                    <form action="../back/desactivar_usuario.php" method="POST" class="inline">
                                        <input type="hidden" name="tipo" value="ofertante">
                                        <input type="hidden" name="id_usuario" value="<?= $o['id'] ?>">
                                        <input type="hidden" name="accion" value="reactivar">
                                        <button type="submit" class="text-green-600 hover:underline"
                                            onclick="return confirm('¿Reactivar ofertante?')">Reactivar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php if ($activo): ?>
                            <tr id="ofertante-<?= $o['id'] ?>" class="hidden bg-gray-50">
                                <td colspan="5" class="p-4">
                                    <form action="../back/desactivar_usuario.php" method="POST">
                                        <input type="hidden" name="tipo" value="ofertante">
                                        <input type="hidden" name="id_usuario" value="<?= $o['id'] ?>">
                                        <input type="hidden" name="accion" value="desactivar">
                                        <textarea name="motivo" required class="w-full border p-2 rounded mb-2"
                                            placeholder="Motivo"></textarea>
                                        <button class="bg-red-600 text-white px-4 py-2 rounded">Confirmar desactivación</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- DEMANDANTES -->
        <section id="section-demandantes" class="dashboard-section hidden">
            <h2 class="text-xl font-semibold mb-2">Demandantes</h2>
            <table class="w-full bg-white rounded shadow mb-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Nombre</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Activo</th>
                        <th class="p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($demandantes as $d): ?>
                        <?php $activo = (int) $d['activo']; ?>
                        <tr class="border-t">
                            <td class="p-2"><?= $d['id'] ?></td>
                            <td class="p-2"><?= htmlspecialchars($d['first_name'] . ' ' . $d['surname']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($d['email']) ?></td>
                            <td class="p-2"><?= $activo ? 'Sí' : 'No' ?></td>
                            <td class="p-2">
                                <?php if ($activo): ?>
                                    <button class="text-red-600 toggle-form"
                                        data-form="demandante-<?= $d['id'] ?>">Desactivar</button>
                                <?php else: ?>
                                    <form action="../back/desactivar_usuario.php" method="POST" class="inline">
                                        <input type="hidden" name="tipo" value="demandante">
                                        <input type="hidden" name="id_usuario" value="<?= $d['id'] ?>">
                                        <input type="hidden" name="accion" value="reactivar">
                                        <button type="submit" class="text-green-600 hover:underline"
                                            onclick="return confirm('¿Reactivar demandante?')">Reactivar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr id="demandante-<?= $d['id'] ?>" class="hidden bg-gray-50">
                            <td colspan="5" class="p-4">
                                <form action="../back/desactivar_usuario.php" method="POST">
                                    <input type="hidden" name="tipo" value="demandante">
                                    <input type="hidden" name="id_usuario" value="<?= $d['id'] ?>">
                                    <input type="hidden" name="accion" value="desactivar">
                                    <textarea name="motivo" required class="w-full border p-2 rounded mb-2"
                                        placeholder="Motivo"></textarea>
                                    <button class="bg-red-600 text-white px-4 py-2 rounded">Confirmar desactivación</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- ACTIVIDADES NO VISADAS -->
        <section id="section-actividades" class="dashboard-section hidden">
            <h2 class="text-xl font-semibold mb-2">Actividades pendientes</h2>
            <table class="w-full bg-white rounded shadow mb-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Nombre</th>
                        <th class="p-2">Tipo</th>
                        <th class="p-2">Ofertante</th>
                        <th class="p-2">Fecha</th>
                        <th class="p-2">Precio</th>
                        <th class="p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($actividadesNoVisadas as $act): ?>
                        <tr class="border-t">
                            <td class="p-2"><?= $act['id'] ?></td>
                            <td class="p-2"><?= htmlspecialchars($act['name']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($act['type']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($act['first_name'] . ' ' . $act['surname']) ?></td>
                            <td class="p-2"><?= $act['date'] ?></td>
                            <td class="p-2"><?= $act['price'] ?>€</td>
                            <td class="p-2 space-x-2">
                                <a href="../back/visar_actividad.php?id=<?= $act['id'] ?>&from=admin"
                                    onclick="return confirm('¿Visar actividad?')" class="text-green-600 hover:underline">
                                    Visar
                                </a>
                                <a href="../back/eliminar_actividad_back.php?id=<?= $act['id'] ?>&section=actividades"
                                    onclick="return confirm('¿Eliminar actividad?')"
                                    class="text-red-600 hover:underline">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- ACTIVIDADES VISADAS -->
        <section id="section-actividades-visadas" class="dashboard-section hidden">
            <h2 class="text-xl font-semibold mb-2">Actividades visadas</h2>
            <table class="w-full bg-white rounded shadow mb-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Nombre</th>
                        <th class="p-2">Tipo</th>
                        <th class="p-2">Fecha</th>
                        <th class="p-2">Precio</th>
                        <th class="p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($actividadesVisadas as $act): ?>
                        <tr class="border-t">
                            <td class="p-2"><?= $act['id'] ?></td>
                            <td class="p-2"><?= htmlspecialchars($act['name']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($act['type']) ?></td>
                            <td class="p-2"><?= $act['date'] ?></td>
                            <td class="p-2"><?= $act['price'] ?>€</td>
                            <td class="p-2">
                                <a href="../back/eliminar_actividad_back.php?id=<?= $act['id'] ?>&section=actividades-visadas"
                                    onclick="return confirm('¿Eliminar actividad?')"
                                    class="text-red-600 hover:underline">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

    </main>

    <script>
        $(function () {
            // Cambiar secciones
            $('.menu-btn').on('click', function () {
                const section = $(this).data('section');
                $('.dashboard-section').addClass('hidden');
                $('#section-' + section).removeClass('hidden');
            });

            // Mantener sección abierta desde GET
            const params = new URLSearchParams(window.location.search);
            const section = params.get('section');
            if (section) {
                $('.dashboard-section').addClass('hidden');
                $('#section-' + section).removeClass('hidden');
            }

            // Formulario Nuevo Administrador
            $('#btn-nuevo-admin').on('click', () => $('#form-nuevo-admin').toggleClass('hidden'));

            // Formulario Nuevo Gestor
            $('#btn-nuevo-gestor').on('click', () => $('#form-nuevo-gestor').toggleClass('hidden'));

            // Toggle formularios de desactivación
            $('.toggle-form').on('click', function () {
                const id = $(this).data('form');
                $('#' + id).toggleClass('hidden');
            });
        });
    </script>

</body>

</html>