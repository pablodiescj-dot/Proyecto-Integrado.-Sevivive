<?php
require_once "utiles/variables.php";
require_once "utiles/funciones.php";

session_name("sesion-privada");
session_start();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);
$id = (int)$_GET['id'];

// Obtener datos de la actividad
$stmt = $conexion->prepare("
    SELECT a.*, 
           o.first_name AS ofertante_name, 
           o.surname AS ofertante_surname
    FROM actividades a
    LEFT JOIN ofertantes o ON a.id_ofertante = o.id
    WHERE a.id = ?
");
$stmt->execute([$id]);
$actividad = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$actividad) {
    header("Location: index.php");
    exit;
}

$plazas_disponibles = $actividad['total_seats'] - $actividad['seats_filled'];

$idUsuario = $_SESSION['id_usuario'] ?? null;
$inscrito = false;
if ($idUsuario) {
    $q = $conexion->prepare("SELECT 1 FROM inscripciones WHERE id_usuario = ? AND id_actividad = ?");
    $q->execute([$idUsuario, $id]);
    $inscrito = $q->fetch() ? true : false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($actividad['name']) ?> | Sevivive</title>
<link rel="icon" href="images/logo/icono.ico" type="image/x-icon">
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">

<nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-blue-600">SEVIVIVE</h1>
    <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-blue-600">Inicio</a>
        <a href="contacto.php" class="text-gray-600 hover:text-blue-600">Contacto</a>
        <a href="actividades.php" class="text-gray-600 hover:text-blue-600 font-semibold">Actividades</a>
        <?php if(isset($_SESSION['email'])): ?>
            <a href="Perfil.php" class="text-gray-600 hover:text-blue-600">Tu perfil</a>
            <a href="back/logout.php" class="text-red-500 hover:text-red-700 font-semibold">Salir</a>
        <?php else: ?>
            <a href="login_estandar/login.php" class="text-blue-600 font-semibold">Login</a>
        <?php endif; ?>
    </div>
</nav>

<main class="max-w-5xl mx-auto p-6 grid grid-cols-1 gap-6">

    <article class="bg-white rounded-2xl shadow overflow-hidden">
        <img src="<?= htmlspecialchars($actividad['image']) ?>" 
             alt="<?= htmlspecialchars($actividad['name']) ?>"
             class="w-full h-80 object-cover">

        <div class="p-6 space-y-4">
            <span class="inline-block bg-blue-100 text-blue-700 text-sm px-3 py-1 rounded-full">
                <?= htmlspecialchars($actividad['type']) ?>
            </span>

            <h1 class="text-3xl font-bold text-gray-900"><?= htmlspecialchars($actividad['name']) ?></h1>
            <p class="text-gray-700"><?= nl2br(htmlspecialchars($actividad['description'])) ?></p>

            <div class="flex flex-col sm:flex-row justify-between text-gray-800 mb-3 gap-3">
                <p><strong>Fecha:</strong> <?= htmlspecialchars($actividad['date']) ?></p>
                <p><strong>Precio:</strong> <?= htmlspecialchars($actividad['price']) ?> €</p>
                <p><strong>Plazas:</strong> <?= $plazas_disponibles ?> / <?= $actividad['total_seats'] ?></p>
            </div>

            <?php if($actividad['id_ofertante'] != 0): ?>
                <p class="text-sm text-gray-500"><strong>Ofertante:</strong> <?= htmlspecialchars($actividad['ofertante_name'] . ' ' . $actividad['ofertante_surname']) ?></p>
            <?php endif; ?>

            <div class="mt-4">
                <?php if(!$idUsuario): ?>
                    <a href="login_estandar/login.php" 
                       class="inline-block w-full bg-gray-400 text-white py-3 rounded-lg text-center">
                       Inicia sesión para inscribirte
                    </a>
                <?php elseif($inscrito): ?>
                    <form action="back/desinscribir.php" method="POST">
                        <input type="hidden" name="id_actividad" value="<?= $actividad['id'] ?>">
                        <button type="submit" class="inline-block w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg">
                            Despuntarme
                        </button>
                    </form>
                <?php elseif($plazas_disponibles > 0): ?>
                    <form action="back/inscribir.php" method="POST">
                        <input type="hidden" name="id_actividad" value="<?= $actividad['id'] ?>">
                        <button type="submit" class="inline-block w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg">
                            Unirme (<?= $plazas_disponibles ?> plazas disponibles)
                        </button>
                    </form>
                <?php else: ?>
                    <button class="inline-block w-full bg-red-400 text-white py-3 rounded-lg" disabled>
                        Plazas agotadas
                    </button>
                <?php endif; ?>
            </div>

            <a href="Index.php" class="inline-block mt-4 text-sm text-blue-600 hover:underline">
                ← Volver a actividades
            </a>

        </div>
    </article>

</main>
</body>
</html>
