<?php
// setup_db.php — Crear base de datos y tablas del blog
// Acceder UNA VEZ: http://localhost/proyecto/blog-tecnologia/php/setup_db.php

mysqli_report(MYSQLI_REPORT_OFF);

$host = '127.0.0.1';
$port = 3307;
$user = 'root';
$pass = '4591096767';

$mysqli = @new mysqli($host, $user, $pass, '', $port);
if ($mysqli->connect_errno) {
    $mysqli = @new mysqli($host, $user, '', '', $port);
}
if ($mysqli->connect_errno) {
    die("Error de conexión: " . $mysqli->connect_error);
}

echo "<pre>";
echo " MySQL conectado.\n\n";

// --- Crear base de datos ---
$mysqli->query("CREATE DATABASE IF NOT EXISTS `blog_tecnologia_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db('blog_tecnologia_db');
echo " Base de datos 'blog_tecnologia_db' lista.\n\n";

// --- Tabla usuarios ---
$mysqli->query("CREATE TABLE IF NOT EXISTS `usuarios` (
    `id`             INT AUTO_INCREMENT PRIMARY KEY,
    `nombre`         VARCHAR(100) NOT NULL,
    `correo`         VARCHAR(100) NOT NULL UNIQUE,
    `usuario`        VARCHAR(50) NOT NULL UNIQUE,
    `contrasena`     VARCHAR(256) NOT NULL,
    `rol`            ENUM('admin','visor') NOT NULL DEFAULT 'visor',
    `suscripcion`    ENUM('ninguna','basica','premium') NOT NULL DEFAULT 'ninguna',
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
echo "✅ Tabla 'usuarios' lista.\n";

// --- Insertar admin por defecto (si no existe) ---
$hash_admin = hash('sha256', 'admin123');
$mysqli->query("INSERT IGNORE INTO `usuarios` 
    (nombre, correo, usuario, contrasena, rol, suscripcion) 
    VALUES ('Administrador', 'admin@blogtec.com', 'admin', '$hash_admin', 'admin', 'premium')");
echo "   → Admin por defecto: usuario=admin | pass=admin123\n\n";

// --- Tabla categorias ---
$mysqli->query("CREATE TABLE IF NOT EXISTS `categorias` (
    `id`     INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
echo "✅ Tabla 'categorias' lista.\n";

$categorias = ['Inteligencia Artificial', 'Desarrollo Web', 'Ciberseguridad', 'Hardware', 'Software', 'Gadgets', 'Noticias Tech'];
foreach ($categorias as $cat) {
    $cat_safe = $mysqli->real_escape_string($cat);
    $mysqli->query("INSERT IGNORE INTO `categorias` (nombre) VALUES ('$cat_safe')");
}
echo "   → Categorías de ejemplo insertadas.\n\n";

// --- Tabla publicaciones ---
$mysqli->query("CREATE TABLE IF NOT EXISTS `publicaciones` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `titulo`          VARCHAR(200) NOT NULL,
    `contenido`       TEXT NOT NULL,
    `imagen`          VARCHAR(255) DEFAULT NULL,
    `categoria_id`    INT NOT NULL,
    `autor_id`        INT NOT NULL,
    `fecha_publicacion` DATE NOT NULL,
    `visible_para`    ENUM('todos','basica','premium') NOT NULL DEFAULT 'todos',
    `creado_en`       DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`autor_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
echo "✅ Tabla 'publicaciones' lista.\n\n";

// --- Tabla membresias / planes ---
$mysqli->query("CREATE TABLE IF NOT EXISTS `planes` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `nombre`      VARCHAR(50) NOT NULL,
    `descripcion` TEXT,
    `precio`      DECIMAL(10,2) NOT NULL,
    `duracion_dias` INT NOT NULL DEFAULT 30,
    `nivel`       ENUM('basica','premium') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
echo "✅ Tabla 'planes' lista.\n";

$mysqli->query("INSERT IGNORE INTO `planes` (id, nombre, descripcion, precio, duracion_dias, nivel) VALUES
(1, 'Membresía Básica',   'Acceso a artículos exclusivos básicos, newsletter mensual y sin anuncios.', 49.00, 30, 'basica'),
(2, 'Membresía Premium',  'Todo lo de Básica + artículos premium, reportes PDF, soporte prioritario y acceso anticipado.', 99.00, 30, 'premium')");
echo "   → Planes de membresía insertados.\n\n";

// --- Tabla suscripciones (historial de pagos) ---
$mysqli->query("CREATE TABLE IF NOT EXISTS `suscripciones` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id`    INT NOT NULL,
    `plan_id`       INT NOT NULL,
    `orden_paypal`  VARCHAR(100) DEFAULT NULL,
    `monto`         DECIMAL(10,2) NOT NULL,
    `estado`        ENUM('pendiente','completado','cancelado') NOT NULL DEFAULT 'pendiente',
    `fecha_inicio`  DATETIME DEFAULT CURRENT_TIMESTAMP,
    `fecha_fin`     DATETIME DEFAULT NULL,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`plan_id`) REFERENCES `planes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
echo "✅ Tabla 'suscripciones' lista.\n\n";

// --- Tabla comentarios ---
$mysqli->query("CREATE TABLE IF NOT EXISTS `comentarios` (
    `id`             INT AUTO_INCREMENT PRIMARY KEY,
    `publicacion_id` INT NOT NULL,
    `usuario_id`     INT NOT NULL,
    `comentario`     TEXT NOT NULL,
    `creado_en`      DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`publicacion_id`) REFERENCES `publicaciones`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
echo "✅ Tabla 'comentarios' lista.\n\n";

echo "🎉 ¡Base de datos lista! <a href='../index.php'>Ir al blog →</a>";
echo "</pre>";
?>
