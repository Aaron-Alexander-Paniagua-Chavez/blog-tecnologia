<?php
// admin/eliminar_publicacion.php — Eliminar publicación
session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id < 1) { header('location: publicaciones.php'); exit; }

// Obtener imagen para eliminarla del disco
$pub_q = mysqli_query($conn, "SELECT imagen FROM publicaciones WHERE id = '$id' LIMIT 1");
if (mysqli_num_rows($pub_q) === 0) { header('location: publicaciones.php'); exit; }
$pub = mysqli_fetch_assoc($pub_q);

// Eliminar imagen del disco si existe
if ($pub['imagen'] && file_exists('../uploads/' . $pub['imagen'])) {
    unlink('../uploads/' . $pub['imagen']);
}

// Eliminar publicación (comentarios se borran por CASCADE)
mysqli_query($conn, "DELETE FROM publicaciones WHERE id = '$id'");

header('location: publicaciones.php?exito=pub_eliminada');
exit;
?>
