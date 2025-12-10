<?php
require_once "../utiles/variables.php";
require_once "../utiles/funciones.php";

// ✅ Solo aceptar POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../public/registro.php");
    exit;
}

// ✅ Recoger datos
$perfil    = $_POST["perfil"] ?? "";
$nombre    = trim($_POST["nombre"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$email     = trim($_POST["email"] ?? "");
$passForm  = $_POST["password"] ?? "";
$direccion = trim($_POST["direccion"] ?? "");

// ✅ Validación básica
if (
    $perfil === "" ||
    $nombre === "" ||
    $apellidos === "" ||
    $email === "" ||
    $passForm === "" ||
    $direccion === ""
) {
    header("Location: ../public/registro.php?error=datos");
    exit;
}

// ✅ Determinar tabla y ROL NUMÉRICO
if ($perfil === "ofertante") {
    $tabla = "ofertantes";
    $rolNumerico = 4;
} else {
    $tabla = "demandantes";
    $rolNumerico = 3;
}

// ✅ Conexión
$conexion = conectarPDO($host, $user, $password, $bbdd);

try {

    /* =====================================================
       1️⃣ Verificar email SOLO en la tabla correspondiente
       ===================================================== */
    $sqlCheck = "
        SELECT email
        FROM $tabla
        WHERE email = :email
    ";

    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->execute([":email" => $email]);

    if ($stmtCheck->fetch()) {
        header("Location: ../public/registro.php?error=email");
        exit;
    }

    /* =====================================================
       2️⃣ Preparar datos
       ===================================================== */
    $passwordHash = password_hash($passForm, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(16));

    /* =====================================================
       3️⃣ Insertar usuario
       ===================================================== */
    $sql = "
        INSERT INTO $tabla
        (first_name, surname, email, address_, password_, role_, token, fecha_creacion, activo)
        VALUES
        (:first_name, :surname, :email, :address_, :password_, :role_, :token, NOW(), 1)
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ":first_name" => $nombre,
        ":surname"    => $apellidos,
        ":email"      => $email,
        ":address_"   => $direccion,
        ":password_"  => $passwordHash,
        ":role_"      => $rolNumerico,
        ":token"      => $token
    ]);

    /* =====================================================
       4️⃣ Redirección OK
       ===================================================== */
    header("Location: ../Index.php?registro=ok");
    exit;

} catch (PDOException $e) {

    // ✅ Error genérico por seguridad
    header("Location: ../public/registro.php?error=bd");
    exit;
}
