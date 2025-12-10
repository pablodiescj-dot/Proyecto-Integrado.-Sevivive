<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

session_name("sesion-privada");
session_start();

// Solo ofertantes
if (empty($_SESSION['role']) || $_SESSION['role'] != 4) {
    header("Location: ../Index.php");
    exit;
}

// Conexión
$conexion = conectarPDO($host, $user, $password, $bbdd);

// Obtener ID de actividad
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../Perfil.php");
    exit;
}

// Obtener actividad y validar que pertenece al ofertante
$sql = "SELECT * FROM actividades WHERE id = :id AND id_ofertante = :id_ofertante";
$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':id' => $id,
    ':id_ofertante' => $_SESSION['id_usuario']
]);
$actividad = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$actividad) {
    header("Location: ../Perfil.php");
    exit;
}

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $total_seats = $_POST['total_seats'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'] ?? '';
    if ($image) {
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/actividades/$image");
    } else {
        $image = $actividad['image']; // mantener imagen existente
    }

    $sqlUpdate = "UPDATE actividades 
                  SET name = :name, type = :type, description = :description, 
                      date = :date, total_seats = :total_seats, price = :price, image = :image
                  WHERE id = :id AND id_ofertante = :id_ofertante";
    $stmt = $conexion->prepare($sqlUpdate);
    $stmt->execute([
        ':name' => $name,
        ':type' => $type,
        ':description' => $description,
        ':date' => $date,
        ':total_seats' => $total_seats,
        ':price' => $price,
        ':image' => $image,
        ':id' => $id,
        ':id_ofertante' => $_SESSION['id_usuario']
    ]);

    header("Location: ../Perfil.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Editar Actividad | Sevivive</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-blue-600">SEVIVIVE</h1>
  <div class="space-x-4">
    <a href="../Index.php" class="text-gray-600 hover:text-blue-600">Inicio</a>
    <a href="../Perfil.php" class="text-gray-600 hover:text-blue-600 font-semibold">Tu perfil</a>
    <a href="../back/logout.php" class="text-red-500 hover:text-red-700 font-semibold">Salir</a>
  </div>
</nav>

<main class="max-w-4xl mx-auto p-6">
  <div class="bg-white rounded-2xl shadow p-6">
    <h2 class="text-2xl font-bold text-blue-600 mb-6">Editar actividad</h2>
    
    <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nombre de la actividad</label>
        <input type="text" name="name" required value="<?= htmlspecialchars($actividad['name']) ?>"
               class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Tipo de actividad</label>
        <input type="text" name="type" required value="<?= htmlspecialchars($actividad['type']) ?>"
               class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea name="description" rows="4" required
                  class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200"><?= htmlspecialchars($actividad['description']) ?></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Fecha</label>
        <input type="date" name="date" required value="<?= htmlspecialchars($actividad['date']) ?>"
               class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
      </div>

      <div class="flex gap-4">
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700">Total de plazas</label>
          <input type="number" name="total_seats" required min="1" value="<?= htmlspecialchars($actividad['total_seats']) ?>"
                 class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700">Precio (€)</label>
          <input type="number" name="price" required min="0" value="<?= htmlspecialchars($actividad['price']) ?>"
                 class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Imagen</label>
        <input type="file" name="image" accept="image/*" id="fileInput" class="block w-full text-sm">
        <div id="previewImg" class="mt-3 w-48 h-48 flex items-center justify-center rounded-lg bg-gray-100 text-gray-400 text-sm">
          <?php if ($actividad['image']): ?>
            <img src="../<?= htmlspecialchars($actividad['image']) ?>" class="w-48 h-48 object-cover rounded-lg" alt="">
          <?php else: ?>
            Vista previa
          <?php endif; ?>
        </div>
      </div>

      <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-semibold">
        Guardar cambios
      </button>
    </form>

    <form action="../back/eliminar_actividad.php" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta actividad?');" class="mt-4">
      <input type="hidden" name="id" value="<?= htmlspecialchars($actividad['id']) ?>">
      <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold">
        Eliminar actividad
      </button>
    </form>
  </div>
</main>

<script>
document.getElementById('fileInput')?.addEventListener('change', function (evt) {
  const file = evt.target.files && evt.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    const url = e.target.result;
    const preview = document.getElementById('previewImg');
    preview.innerHTML = '';
    const img = document.createElement('img');
    img.src = url;
    img.className = 'w-48 h-48 object-cover rounded-lg';
    preview.appendChild(img);
  };
  reader.readAsDataURL(file);
});
</script>

</body>
</html>
