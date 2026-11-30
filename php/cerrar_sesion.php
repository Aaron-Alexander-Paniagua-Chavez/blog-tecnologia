<?php
// cerrar_sesion.php — Destruye la sesión y redirige al inicio
session_start();
session_unset();
session_destroy();
header('location: ../index.php');
exit;
?>
