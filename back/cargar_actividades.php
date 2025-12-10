<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-privada");
session_start();

$conexion = conectarPDO($host, $user, $password, $bbdd);

$tipo = $_POST['tipo'] ?? "";
$busqueda = $_POST['busqueda'] ?? "";

// Siempre visadas
$sql = "SELECT * FROM actividades WHERE visada = 1";
$params = [];

// Filtro por tipo
if (!empty($tipo)) {
    $sql .= " AND type = ?";
    $params[] = $tipo;
}

// Filtro por nombre de actividad (búsqueda)
if (!empty($busqueda)) {
    $sql .= " AND name LIKE ?";
    $params[] = "%$busqueda%";
}

$stmt = $conexion->prepare($sql);
$stmt->execute($params);
$actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);

$idUsuario = $_SESSION['id_usuario'] ?? null;

if (!$actividades) {
    echo "<p class='text-gray-500 col-span-3 text-center'>No hay actividades disponibles</p>";
    exit;
}

foreach ($actividades as $act):
    $inscrito = false;
    if ($idUsuario) {
        $q = $conexion->prepare("SELECT 1 FROM inscripciones WHERE id_usuario = ? AND id_actividad = ?");
        $q->execute([$idUsuario, $act['id']]);
        $inscrito = $q->fetch() ? true : false;
    }

    $plazas_disponibles = $act['total_seats'] - $act['seats_filled'];
    $plazas_disponibles = max($plazas_disponibles, 0);
?>

<div class="group">
    <article class="bg-white rounded-xl shadow p-4 h-full flex flex-col transition hover:shadow-lg">
        <a href="actividad.php?id=<?= $act['id'] ?>" class="block">
            <img src="<?= htmlspecialchars($act['image']) ?>" class="w-full h-40 object-cover rounded-lg mb-3">
            <h3 class="text-lg font-semibold mb-1 group-hover:text-blue-600"><?= htmlspecialchars($act['name']) ?></h3>
        </a>

        <p class="text-sm text-gray-600 mb-3 line-clamp-3"><?= htmlspecialchars($act['description']) ?></p>
        <p class="text-sm"><strong>Fecha:</strong> <?= htmlspecialchars($act['date']) ?></p>
        <p class="text-sm"><strong>Precio:</strong> <?= htmlspecialchars($act['price']) ?> €</p>
        <p class="text-sm"><strong>Plazas:</strong> <?= $plazas_disponibles ?> / <?= $act['total_seats'] ?> disponibles</p>

        <div class="mt-auto pt-4">
            <?php if (!$idUsuario): ?>
                <a href="login_estandar/login.php" class="block w-full text-center bg-gray-400 text-white rounded py-2">Inicia sesión</a>

            <?php elseif ($inscrito): ?>
                <form action="back/desapuntar.php" method="POST">
                    <input type="hidden" name="id_actividad" value="<?= $act['id'] ?>">
                    <button type="submit" class="block w-full bg-red-500 hover:bg-red-600 text-white rounded py-2">Despuntarme</button>
                </form>

            <?php elseif ($plazas_disponibles > 0): ?>
                <a href="back/inscribir.php?id=<?= $act['id'] ?>" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white rounded py-2">
                    Unirme (<?= $plazas_disponibles ?> plazas disponibles)
                </a>

            <?php else: ?>
                <button class="block w-full bg-red-400 text-white rounded py-2" disabled>Plazas agotadas</button>
            <?php endif; ?>
        </div>
    </article>
</div>

<?php endforeach; ?>
