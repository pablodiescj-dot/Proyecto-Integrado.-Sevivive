<?php
require_once "utiles/variables.php";
require_once "utiles/funciones.php";
require_once "back/Mensaje.class.php";

session_name("sesion-privada");
session_start();

// Protección
if (empty($_SESSION["email"]) || empty($_SESSION["role"]) || empty($_SESSION['id_usuario'])) {
    header("Location: login_estandar/login.php");
    exit;
}

$conexion = conectarPDO($host, $user, $password, $bbdd);

// Determinar tabla según rol
$tabla = ($_SESSION["role"] == 4) ? "ofertantes" : "demandantes";

// Obtener datos del perfil
$sql = "
    SELECT first_name, surname, email, address_, fecha_creacion, COALESCE(profile_image, '') AS profile_image
    FROM $tabla
    WHERE email = :email
";
$stmt = $conexion->prepare($sql);
$stmt->execute([":email" => $_SESSION["email"]]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    header("Location: index.php");
    exit;
}

// Determinar si es ofertante
$isOfertante = ($_SESSION['role'] == 4);

// ACTIVIDADES CREADAS (solo ofertante)
$actividadesCreadas = [];
if ($isOfertante) {
    $sqlCreadas = "SELECT * FROM actividades WHERE id_ofertante = :id_ofertante ORDER BY date ASC";
    $stmt = $conexion->prepare($sqlCreadas);
    $stmt->execute([':id_ofertante' => $_SESSION['id_usuario']]);
    $actividadesCreadas = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ACTIVIDADES INSCRITAS (cualquiera)
$sqlInscritas = "
    SELECT a.*, i.id_inscripcion
    FROM actividades a
    INNER JOIN inscripciones i ON a.id = i.id_actividad
    WHERE i.id_usuario = :id_usuario
    ORDER BY a.date ASC
";
$stmt = $conexion->prepare($sqlInscritas);
$stmt->execute([':id_usuario' => $_SESSION['id_usuario']]);
$actividadesInscritas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mensajes
$mensajesObj = new Mensaje($conexion, $_SESSION['id_usuario']);
$contactos = $mensajesObj->getContactos();
$contactoId = $_GET['contacto'] ?? ($contactos[0]['id'] ?? null);
$conversacion = [];
if ($contactoId) {
    $conversacion = $mensajesObj->getConversacion($contactoId);
}

// Enviar mensaje
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mensaje'], $_POST['destinatario_id'])) {
    $mensajesObj->enviar($_POST['destinatario_id'], $_POST['mensaje']);
    header("Location: Perfil.php?contacto=" . $_POST['destinatario_id']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="images/logo/icono.ico" type="image/x-icon">
<title>Tu perfil | Sevivive</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-blue-600">SEVIVIVE</h1>
  <div class="space-x-4">
    <a href="index.php" class="text-gray-600 hover:text-blue-600">Inicio</a>
    <a href="contacto.php" class="text-gray-600 hover:text-blue-600">Contacto</a>
    <a href="actividades.php" class="text-gray-600 hover:text-blue-600">Actividades</a>
    <a href="Perfil.php" class="text-gray-600 hover:text-blue-600 font-semibold">Tu perfil</a>
    <a href="back/logout.php" class="text-red-500 hover:text-red-700 font-semibold">Salir</a>
  </div>
</nav>

<main class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">

  <!-- PERFIL -->
  <aside class="lg:col-span-4">
    <div class="bg-white rounded-2xl shadow p-6">
      <div class="flex flex-col items-center">
        <?php if (!empty($usuario['profile_image'])): ?>
          <img id="previewImg" src="uploads/<?= htmlspecialchars($usuario['profile_image']) ?>" alt="Foto de perfil"
               class="w-32 h-32 rounded-full object-cover mb-4 border-4 border-blue-50 shadow">
        <?php else: ?>
          <div id="previewImg" class="w-32 h-32 mb-4 flex items-center justify-center rounded-full bg-gray-100 text-gray-400 text-sm">
            Sin imagen
          </div>
        <?php endif; ?>
        <h2 class="text-xl font-semibold text-gray-900 mb-1"><?= htmlspecialchars($usuario['first_name'].' '.$usuario['surname']) ?></h2>
        <p class="text-sm text-gray-600 mb-3"><?= htmlspecialchars($usuario['email']) ?></p>
        <p class="text-xs text-gray-500">Alta: <?= htmlspecialchars($usuario['fecha_creacion']) ?></p>
      </div>

      <hr class="my-4">

      <!-- Formulario editar datos -->
      <h3 class="text-lg font-semibold text-blue-600 mb-3">Editar datos</h3>
      <form action="back/actualizar_perfil.php" method="POST" class="space-y-3">
        <input type="text" name="first_name" value="<?= htmlspecialchars($usuario['first_name']) ?>" class="w-full border rounded-lg p-2" required>
        <input type="text" name="surname" value="<?= htmlspecialchars($usuario['surname']) ?>" class="w-full border rounded-lg p-2" required>
        <input type="text" name="address_" value="<?= htmlspecialchars($usuario['address_']) ?>" class="w-full border rounded-lg p-2">
        <div class="flex gap-2">
          <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">Guardar cambios</button>
          <a href="back/eliminar_perfil.php" class="flex-1 text-center bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg font-semibold"
             onclick="return confirm('¿Seguro que quieres eliminar tu perfil?')">Eliminar perfil</a>
        </div>
      </form>

      <hr class="my-4">

      <!-- Subir foto -->
      <h3 class="text-lg font-semibold text-blue-600 mb-3">Foto de perfil</h3>
      <form action="back/subir_imagen.php" method="POST" enctype="multipart/form-data" class="space-y-3">
        <input id="fileInput" type="file" name="imagen" accept="image/*" class="block w-full text-sm" />
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold">Subir imagen</button>
      </form>
    </div>
  </aside>

  <!-- ACTIVIDADES CREADAS -->
  <?php if ($isOfertante): ?>
    <section class="lg:col-span-8 mb-8">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-blue-600">Tus actividades creadas</h2>
        <a href="back/actividad_insertar.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold">Nueva actividad</a>
      </div>

      <?php if ($actividadesCreadas): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <?php foreach ($actividadesCreadas as $act): ?>
            <article class="bg-white rounded-2xl shadow p-0 overflow-hidden flex flex-col h-full border border-gray-100">
              <a href="actividad.php?id=<?= htmlspecialchars($act['id']) ?>" class="block">
                <img src="<?= htmlspecialchars($act['image']) ?>" alt="<?= htmlspecialchars($act['name']) ?>" class="w-full h-44 object-cover transition-transform duration-300 hover:scale-105">
              </a>
              <div class="p-4 flex flex-col flex-1">
                <div class="flex justify-between items-start gap-4">
                  <div>
                    <h3 class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($act['name']) ?></h3>
                    <p class="text-sm text-gray-500"><?= htmlspecialchars($act['type']) ?>
                    <?php if ($act['visada'] == 0): ?>
                      <span class="text-yellow-600 font-semibold ml-2">(Pendiente de visado)</span>
                    <?php endif; ?>
                    </p>
                  </div>
                  <div class="text-sm text-gray-700 text-right">
                    <div><strong><?= htmlspecialchars($act['price']) ?> €</strong></div>
                    <div class="text-xs text-gray-500">Fecha: <?= htmlspecialchars($act['date']) ?></div>
                  </div>
                </div>

                <p class="mt-3 text-sm text-gray-600 line-clamp-3"><?= htmlspecialchars($act['description']) ?></p>

                <div class="mt-auto pt-4 flex gap-3">
                  <a href="back/actividad_editar.php?id=<?= htmlspecialchars($act['id']) ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg font-semibold">Editar</a>
                  <a href="back/eliminar_actividad.php?id=<?= htmlspecialchars($act['id']) ?>" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg font-semibold" onclick="return confirm('¿Seguro que quieres eliminar esta actividad?');">Eliminar</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="bg-white rounded-xl shadow p-6 text-center text-gray-600">
          <p class="mb-3">No has creado ninguna actividad.</p>
        </div>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <!-- ACTIVIDADES INSCRITAS -->
  <section class="<?= $isOfertante ? 'lg:col-span-8' : 'lg:col-span-12' ?>">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-2xl font-bold text-blue-600">Tus actividades inscritas</h2>
      <a href="actividades.php" class="text-sm text-gray-600 hover:underline">Ver todas las actividades</a>
    </div>

    <?php if ($actividadesInscritas): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <?php foreach ($actividadesInscritas as $act): ?>
          <article class="bg-white rounded-2xl shadow p-0 overflow-hidden flex flex-col h-full border border-gray-100">
            <a href="actividad.php?id=<?= htmlspecialchars($act['id']) ?>" class="block">
              <img src="<?= htmlspecialchars($act['image']) ?>" alt="<?= htmlspecialchars($act['name']) ?>" class="w-full h-44 object-cover transition-transform duration-300 hover:scale-105">
            </a>
            <div class="p-4 flex flex-col flex-1">
              <div class="flex justify-between items-start gap-4">
                <div>
                  <h3 class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($act['name']) ?></h3>
                  <p class="text-sm text-gray-500"><?= htmlspecialchars($act['type']) ?></p>
                </div>
                <div class="text-sm text-gray-700 text-right">
                  <div><strong><?= htmlspecialchars($act['price']) ?> €</strong></div>
                  <div class="text-xs text-gray-500">Fecha: <?= htmlspecialchars($act['date']) ?></div>
                </div>
              </div>

              <p class="mt-3 text-sm text-gray-600 line-clamp-3"><?= htmlspecialchars($act['description']) ?></p>

              <div class="mt-auto pt-4 flex gap-3">
                <form action="back/desapuntar.php" method="POST" onsubmit="return confirm('¿Seguro que quieres desapuntarte?');">
                  <input type="hidden" name="id_actividad" value="<?= htmlspecialchars($act['id']) ?>">
                  <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg font-semibold">Desapuntarme</button>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="bg-white rounded-xl shadow p-6 text-center text-gray-600">
        <p class="mb-3">No estás inscrito en ninguna actividad.</p>
      </div>
    <?php endif; ?>
  </section>

  <!-- MENSAJES -->
  <section class="lg:col-span-12 mt-8">
    <div class="bg-white rounded-2xl shadow p-6">
      <h2 class="text-2xl font-bold text-blue-600 mb-4">Tus contactos</h2>
      <div class="flex flex-col md:flex-row gap-4">

        <!-- Lista de contactos -->
        <div class="md:w-1/3 border-r pr-4">
          <ul class="space-y-2">
            <?php foreach ($contactos as $c): ?>
              <li>
                <a href="Perfil.php?contacto=<?= $c['id'] ?>" class="text-blue-600 hover:underline <?= $contactoId == $c['id'] ? 'font-bold' : '' ?>">
                  <?= htmlspecialchars($c['first_name'].' '.$c['surname']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Conversación -->
        <div class="md:w-2/3">
          <?php if ($contactoId): ?>
            <h3 class="text-lg font-semibold mb-2">Conversación con <?= htmlspecialchars($contactos[array_search($contactoId, array_column($contactos,'id'))]['first_name'] ?? '') ?></h3>
            <div class="space-y-3 max-h-96 overflow-y-auto mb-4">
              <?php foreach ($conversacion as $msg): ?>
                <div class="<?= $msg['remitente_id'] == $_SESSION['id_usuario'] ? 'text-right' : 'text-left' ?>">
                  <span class="inline-block bg-gray-100 p-2 rounded-lg"><?= htmlspecialchars($msg['mensaje']) ?></span>
                  <div class="text-xs text-gray-400"><?= $msg['fecha'] ?></div>
                </div>
              <?php endforeach; ?>
            </div>
            <form action="Perfil.php?contacto=<?= $contactoId ?>" method="POST" class="flex gap-2">
              <input type="hidden" name="destinatario_id" value="<?= $contactoId ?>">
              <input type="text" name="mensaje" placeholder="Escribe un mensaje..." required class="flex-1 border rounded-lg p-2 focus:ring focus:ring-blue-200">
              <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">Enviar</button>
            </form>
          <?php else: ?>
            <p class="text-gray-500">Selecciona un contacto para ver la conversación.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

</main>

<script>
document.getElementById('fileInput')?.addEventListener('change', function(evt){
  const file = evt.target.files && evt.target.files[0];
  if(!file) return;
  const reader = new FileReader();
  reader.onload = function(e){
    const url = e.target.result;
    const preview = document.getElementById('previewImg');
    if(preview && preview.tagName === 'IMG'){
      preview.src = url;
    } else if(preview){
      preview.innerHTML = '';
      const img = document.createElement('img');
      img.src = url;
      img.className = 'w-32 h-32 rounded-full object-cover mb-4 border-4 border-blue-50 shadow';
      preview.appendChild(img);
    }
  };
  reader.readAsDataURL(file);
});
</script>

</body>
</html>
