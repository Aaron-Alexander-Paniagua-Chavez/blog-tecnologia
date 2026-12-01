<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: ../index.php?page=login');
    exit;
}

$correo     = trim($_POST['correo'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

if (empty($correo) || empty($contrasena)) {
    header('location: ../index.php?page=login&error=campos_vacios');
    exit;
}

$correo_safe = mysqli_real_escape_string($conn, $correo);
$query = "SELECT * FROM usuario WHERE mail = '$correo_safe' LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $pass_ok = password_verify($contrasena, $user['pass']) || (hash('sha256', $contrasena) === $user['pass']);

    if ($pass_ok) {
        $_SESSION['usuario_id']  = $user['id_usr'];
        $_SESSION['nombre']      = $user['nom_usr'];
        $_SESSION['correo']      = $user['mail'];
        $_SESSION['usuario']     = $user['nom_usr'];
        $_SESSION['rol']         = ((int)$user['tip_usu'] === 1) ? 'admin' : 'visor';

        $sub_q = mysqli_query($conn, "SELECT p.nivel FROM suscripciones s JOIN planes p ON s.plan_id = p.id WHERE s.usuario_id = " . (int)$user['id_usr'] . " AND s.estado = 'completado' ORDER BY s.id DESC LIMIT 1");
        if ($sub_q && mysqli_num_rows($sub_q) > 0) {
            $sub = mysqli_fetch_assoc($sub_q);
            $_SESSION['suscripcion'] = strtolower($sub['nivel']);
        } else {
            $_SESSION['suscripcion'] = 'ninguna';
        }

        if ($_SESSION['rol'] === 'admin') {
            header('location: ../admin/dashboard.php');
        } else {
            header('location: ../index.php');
        }
        exit;
    }
}

header('location: ../index.php?page=login&error=credenciales');
exit;
?>
