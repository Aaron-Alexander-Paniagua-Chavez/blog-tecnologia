<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header('location: ../index.php');
    exit;
}

$usuario_id = (int)$_SESSION['usuario_id'];
$plan_id    = (int)($_GET['plan_id'] ?? 0);
$order_id   = mysqli_real_escape_string($conn, $_GET['orderID'] ?? '');

if ($plan_id < 1 || empty($order_id)) {
    header('location: ../index.php?page=membresias&error=pago_invalido');
    exit;
}

$plan_q = mysqli_query($conn, "SELECT * FROM planes WHERE id = '$plan_id' LIMIT 1");
if (mysqli_num_rows($plan_q) === 0) {
    header('location: ../index.php?page=membresias');
    exit;
}
$plan = mysqli_fetch_assoc($plan_q);

$fecha_fin = date('Y-m-d H:i:s', strtotime('+' . $plan['duracion_dias'] . ' days'));
$monto     = $plan['precio'];
$nivel     = $plan['nivel'];

mysqli_query($conn, "INSERT INTO suscripciones (usuario_id, plan_id, orden_paypal, monto, estado, fecha_inicio, fecha_fin)
    VALUES ('$usuario_id', '$plan_id', '$order_id', '$monto', 'completado', NOW(), '$fecha_fin')");

$_SESSION['suscripcion'] = $nivel;

header('location: ../index.php?page=membresias&exito=suscripcion_ok&plan=' . urlencode($plan['nombre']));
exit;
?>
