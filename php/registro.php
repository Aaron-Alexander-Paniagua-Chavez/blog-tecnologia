<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: ../index.php?page=registro');
    exit;
}

$nombre_completo = trim($_POST['nombre_completo'] ?? ($_POST['nombre'] ?? ''));
$correo          = trim($_POST['correo'] ?? '');
$contrasena      = $_POST['contrasena'] ?? '';
$confirmar       = $_POST['confirmar'] ?? '';
$acepta          = $_POST['acepta_terminos'] ?? '';

if ($nombre_completo === '' || $correo === '' || $contrasena === '' || $confirmar === '' || $acepta === '') {
    header('location: ../index.php?page=registro&error=campos_vacios');
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header('location: ../index.php?page=registro&error=correo_invalido');
    exit;
}

if (strlen($contrasena) < 6) {
    header('location: ../index.php?page=registro&error=password_corta');
    exit;
}

if ($contrasena !== $confirmar) {
    header('location: ../index.php?page=registro&error=password_no_coincide');
    exit;
}

try {
    $stmt = $conn->prepare("SELECT id_usr FROM usuario WHERE mail = ? LIMIT 1");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        header('location: ../index.php?page=registro&error=correo_duplicado');
        exit;
    }
    $stmt->close();

    $hash_bcrypt = password_hash($contrasena, PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO usuario (nom_usr, mail, pass, tip_usu) VALUES (?, ?, ?, 2)");
    $stmt->bind_param("sss", $nombre_completo, $correo, $hash_bcrypt);
    $stmt->execute();
    $stmt->close();
} catch (Throwable $e) {
    header('location: ../index.php?page=registro&error=error_db');
    exit;
}

header('location: ../index.php?page=login&exito=registro_ok');
exit;
?>
