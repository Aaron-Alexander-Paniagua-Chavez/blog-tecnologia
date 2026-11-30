<?php
include 'conexion.php';

$nombre_completo = trim($_POST['nombre_completo'] ?? ($_POST['nombre'] ?? ''));
$correo          = trim($_POST['correo'] ?? '');
$contrasena      = $_POST['contrasena'] ?? '';

if (empty($nombre_completo) || empty($correo) || empty($contrasena)) {
    echo '<script>alert("Completa todos los campos"); window.location = "../index.php?page=registro";</script>';
    exit();
}

$correo_safe = mysqli_real_escape_string($conn, $correo);
$verificar_correo = mysqli_query($conn, "SELECT id_usr FROM usuario WHERE mail='$correo_safe'");
if ($verificar_correo && mysqli_num_rows($verificar_correo) > 0) {
    echo '<script>alert("Este correo ya está registrado"); window.location = "../index.php?page=registro";</script>';
    exit();
}

$hash_bcrypt = password_hash($contrasena, PASSWORD_BCRYPT);
$stmt = $conn->prepare("INSERT INTO usuario (nom_usr, mail, pass, tip_usu) VALUES (?, ?, ?, 2)");
if ($stmt) {
    $stmt->bind_param("sss", $nombre_completo, $correo, $hash_bcrypt);
    if ($stmt->execute()) {
        $stmt->close();
        echo '<script>alert("Usuario registrado exitosamente!"); window.location = "../index.php?page=login";</script>';
        exit();
    }
    $stmt->close();
}

echo '<script>alert("Error al registrar usuario: ' . mysqli_error($conn) . '"); window.location = "../index.php?page=registro";</script>';
?>
