<?php

// auth.php — Funciones auxiliares de sesión y autenticacion


function requireLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header('location: ' . BASE_URL . 'index.php?page=login');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['rol'] !== 'admin') {
        header('location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function isAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

function tieneAcceso($nivel) {
    if ($nivel === 'todos') return true;
    if (!isLoggedIn()) return false;
    $suscripcion = $_SESSION['suscripcion'] ?? 'ninguna';
    if ($nivel === 'basica') return in_array($suscripcion, ['basica', 'premium']);
    if ($nivel === 'premium') return $suscripcion === 'premium';
    return false;
}
?>
