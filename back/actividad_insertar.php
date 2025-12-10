<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_name("sesion-privada");
session_start();

// Solo ofertantes
if (empty($_SESSION['role']) || $_SESSION['role'] != 4) {
    header("Location: ../Index.php");
    exit;
}

$msg_success = $_SESSION['msg_success'] ?? '';
$msg_error = $_SESSION['msg_error'] ?? '';
unset($_SESSION['msg_success'], $_SESSION['msg_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $type = trim($_POST['type']);
    $description = trim($_POST['description']);
    $date = $_POST['date'];
    $total_seats = $_POST['total_seats'];
    $price = $_POST['price'];

    if (!$name || !$type || !$description || !$date || !$total_seats || !$price) {
        $_SESSION['msg_error'] = "Todos los campos son obligatorios.";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = 'images/actividades/' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../" . $image);
    }

    $conexion = conectarPDO($host, $user, $password, $bbdd);

    // Insertar actividad con visada = 0
    $sql = "INSERT INTO actividades 
        (name, type, description, image, date, total_seats, price, id_ofertante, visada) 
        VALUES (:name, :type, :description, :image, :date, :total_seats, :price, :id_ofertante, 0)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':type' => $type,
        ':description' => $description,
        ':image' => $image,
        ':date' => $date,
        ':total_seats' => $total_seats,
        ':price' => $price,
        ':id_ofertante' => $_SESSION['id_usuario']
    ]);

    // Enviar correo al ofertante
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sevivive082@gmail.com';
        $mail->Password = 'qrmxtvsz zvue uenn'; // contraseña de aplicación
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('no-reply@sevivive.com', 'Sevivive');
        $mail->addAddress($_SESSION['email'], $_SESSION['nombre']);
        $mail->isHTML(true);
        $mail->Subject = 'Tu actividad está pendiente de visado';

        $imageHtml = '';
        if (!empty($image)) {
            $urlImagen = "https://tudominio.com/{$image}"; // Cambia tudominio.com por tu dominio real
            $imageHtml = "<p><strong>Imagen subida:</strong><br><img src='{$urlImagen}' style='max-width:100%;border-radius:8px;'></p>";
        }

        $mail->Body = "
        <html>
        <body style='font-family:Arial,sans-serif;background:#f3f4f6;margin:0;padding:0;'>
          <div style='max-width:600px;margin:30px auto;background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);'>
            <h2>Hola " . htmlspecialchars($_SESSION['nombre']) . "!</h2>
            <p>Tu actividad ha sido registrada y está pendiente de aprobación por un administrador.</p>
            <h3>Detalles de la actividad:</h3>
            <ul style='text-align:left;'>
                <li><strong>Nombre:</strong> " . htmlspecialchars($name) . "</li>
                <li><strong>Tipo:</strong> " . htmlspecialchars($type) . "</li>
                <li><strong>Descripción:</strong> " . nl2br(htmlspecialchars($description)) . "</li>
                <li><strong>Fecha:</strong> " . htmlspecialchars($date) . "</li>
                <li><strong>Total de plazas:</strong> " . htmlspecialchars($total_seats) . "</li>
                <li><strong>Precio:</strong> " . htmlspecialchars($price) . "€</li>
            </ul>
            {$imageHtml}
            <p>Una vez que un administrador revise tu actividad, recibirás otra notificación.</p>
          </div>
        </body>
        </html>";

        $mail->send();
        $_SESSION['msg_success'] = "Tu actividad ha sido registrada y está pendiente de visado. Se ha enviado un correo de confirmación.";
    } catch (Exception $e) {
        $_SESSION['msg_error'] = "Actividad registrada, pero no se pudo enviar el correo: " . $mail->ErrorInfo;
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Insertar Actividad | Sevivive</title>
<link rel="icon" href="../images/logo/icono.ico" type="image/x-icon">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">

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

    <?php if ($msg_success): ?>
        <div class="mb-4 p-4 bg-green-200 text-green-800 rounded"><?= htmlspecialchars($msg_success) ?></div>
    <?php endif; ?>
    <?php if ($msg_error): ?>
        <div class="mb-4 p-4 bg-red-200 text-red-800 rounded"><?= htmlspecialchars($msg_error) ?></div>
    <?php endif; ?>

    <h2 class="text-2xl font-bold text-blue-600 mb-6">Insertar nueva actividad</h2>
    
    <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nombre de la actividad</label>
        <input type="text" name="name" required class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Tipo de actividad</label>
        <input type="text" name="type" required class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea name="description" rows="4" required class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200"></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Fecha</label>
        <input type="date" name="date" required class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
      </div>

      <div class="flex gap-4">
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700">Total de plazas</label>
          <input type="number" name="total_seats" required min="1" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700">Precio (€)</label>
          <input type="number" name="price" required min="0" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Imagen</label>
        <input type="file" name="image" accept="image/*" id="fileInput" class="block w-full text-sm">
        <div id="previewImg" class="mt-3 w-48 h-48 flex items-center justify-center rounded-lg bg-gray-100 text-gray-400 text-sm">
          Vista previa
        </div>
      </div>

      <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold">
        Insertar actividad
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
