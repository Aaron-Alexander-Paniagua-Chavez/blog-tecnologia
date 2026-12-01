<?php

session_start();
include 'php/conexion.php';
include 'php/auth.php';

define('BASE_URL', '/proyecto/blog-tecnologia/');

$page = $_GET['page'] ?? 'inicio';

// Páginas válidas
$paginas_validas = ['inicio', 'login', 'registro', 'articulo', 'membresias', 'carrito', 'pago', 'mi_cuenta', 'cerrar_sesion'];
if (!in_array($page, $paginas_validas)) $page = 'inicio';

// Redirigir si ya está logueado
if ($page === 'login' && isLoggedIn()) {
    if (isAdmin()) header('location: admin/dashboard.php');
    else header('location: index.php');
    exit;
}
if ($page === 'registro' && isLoggedIn()) {
    header('location: index.php');
    exit;
}
if ($page === 'cerrar_sesion') {
    session_unset();
    session_destroy();
    header('location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'agregar_carrito') {
    $plan_id = (int)($_POST['plan_id'] ?? 0);
    $plan = mysqli_query($conn, "SELECT id FROM planes WHERE id = $plan_id LIMIT 1");
    if ($plan && mysqli_num_rows($plan) === 1) $_SESSION['carrito_plan'] = $plan_id;
    header('location: index.php?page=carrito');
    exit;
}

if ($page === 'carrito' && isset($_GET['quitar'])) {
    unset($_SESSION['carrito_plan']);
    header('location: index.php?page=carrito');
    exit;
}

// Funciones de alerta
function getAlerta() {
    $error  = $_GET['error'] ?? '';
    $exito  = $_GET['exito'] ?? '';
    $alertas = [
        'campos_vacios'       => ['danger',  'Por favor completa todos los campos.'],
        'credenciales'        => ['danger',  'Correo o contraseña incorrectos.'],
        'password_no_coincide'=> ['danger',  'Las contraseñas no coinciden.'],
        'password_corta'      => ['warning', 'La contraseña debe tener al menos 6 caracteres.'],
        'correo_invalido'     => ['danger',  'El correo electrónico no es válido.'],
        'correo_duplicado'    => ['warning', 'Este correo ya está registrado.'],
        'usuario_duplicado'   => ['warning', 'Este nombre de usuario ya está en uso.'],
        'error_db'            => ['danger',  'Error al guardar datos. Intenta de nuevo.'],
        'registro_ok'         => ['success', '¡Registro exitoso! Ya puedes iniciar sesión.'],
        'suscripcion_ok'      => ['success', '¡Suscripción activada con éxito! Bienvenido a ' . ($_GET['plan'] ?? 'la membresía') . '.'],
        'pago_invalido'       => ['danger',  'El pago no pudo procesarse correctamente.'],
    ];
    $key = !empty($error) ? $error : $exito;
    return $alertas[$key] ?? null;
}

$alerta = getAlerta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechBlog MX — Blog de Tecnología</title>
    <!-- Bootstrap Vapor Theme via Bootswatch CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/vapor/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="assets/css/estilos.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f4f8; }
    </style>
</head>
<body>

<!-- ==================== NAVBAR ==================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-microchip me-2"></i>Tech<span>Blog</span> MX
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false"
                aria-label="Abrir menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $page==='inicio' ? 'active' : '' ?>" href="index.php">
                        <i class="fas fa-home me-1"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page==='membresias' ? 'active' : '' ?>" href="index.php?page=membresias">
                        <i class="fas fa-crown me-1"></i>Membresías
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['nombre']) ?>
                            <?php if ($_SESSION['suscripcion'] !== 'ninguna'): ?>
                                <span class="badge bg-warning text-dark ms-1">
                                    <?= ucfirst($_SESSION['suscripcion']) ?>
                                </span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?page=mi_cuenta">
                                <i class="fas fa-id-card me-2"></i>Mi Cuenta
                            </a></li>
                            <?php if (isAdmin()): ?>
                                <li><a class="dropdown-item" href="admin/dashboard.php">
                                    <i class="fas fa-tachometer-alt me-2"></i>Panel Admin
                                </a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?page=cerrar_sesion">
                                <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $page==='login' ? 'active' : '' ?>" href="index.php?page=login">
                            <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-info btn-sm ms-2 mt-1" href="index.php?page=registro">
                            <i class="fas fa-user-plus me-1"></i>Registrarse
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ==================== ALERTA FLASH ==================== -->
<?php if ($alerta): ?>
<div class="alert alert-<?= $alerta[0] ?> alert-dismissible fade show alert-flash" role="alert">
    <i class="fas fa-<?= $alerta[0]==='success' ? 'check-circle' : ($alerta[0]==='danger' ? 'exclamation-circle' : 'exclamation-triangle') ?> me-2"></i>
    <?= htmlspecialchars($alerta[1]) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ==================== CONTENIDO DINÁMICO ==================== -->
<?php
switch ($page) {

    // ========================================================
    case 'inicio':
    // ========================================================
        // Categoría filtro
        $cat_id = (int)($_GET['categoria'] ?? 0);

        // Artículos
        $where = "WHERE b.estado = 'publicada'";

        if ($cat_id > 0) {
            $cat_q = mysqli_query($conn, "SELECT nombre FROM categorias WHERE id = $cat_id LIMIT 1");
            if ($cat_q && mysqli_num_rows($cat_q) > 0) {
                $cat_nombre = mysqli_real_escape_string($conn, mysqli_fetch_assoc($cat_q)['nombre']);
                $where .= " AND b.tags = '$cat_nombre'";
            }
        }

        $pubs_q = "SELECT b.id_blog AS id, b.titulo, b.`desc` AS contenido, b.img AS imagen,
                          b.tags AS categoria, b.visible_para, b.fecha_publicacion, b.id_autor,
                          COALESCE(u.nom_usr, 'Administrador') AS autor
                   FROM blog b
                   LEFT JOIN usuario u ON u.id_usr = b.id_autor
                   $where
                   ORDER BY b.fecha_publicacion DESC
                   LIMIT 12";
        $pubs = mysqli_query($conn, $pubs_q);

        // Categorías para sidebar
        $cats_q = mysqli_query($conn, "SELECT * FROM categorias ORDER BY nombre");

        // Stats
        $total_arts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM blog WHERE estado = 'publicada'"))[0];
        $total_miem = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM suscripciones"))[0];
        ?>

        <!-- HERO -->
        <section class="hero-section">
            <div class="container text-center">
                <span class="badge bg-info mb-3 px-3 py-2">
                    <i class="fas fa-rocket me-1"></i>Blog de Tecnología
                </span>
                <h1>Mantente al día con la tecnología</h1>
                <p class="lead mb-4">Artículos, análisis y noticias del mundo tech. Únete a nuestra comunidad.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="#articulos" class="btn btn-info btn-lg">
                        <i class="fas fa-newspaper me-2"></i>Explorar artículos
                    </a>
                    <?php if (!isLoggedIn()): ?>
                        <a href="index.php?page=membresias" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-crown me-2"></i>Ver membresías
                        </a>
                    <?php endif; ?>
                </div>
                <div class="mt-5 d-flex justify-content-center gap-5">
                    <div class="text-center">
                        <div class="display-6 fw-bold text-info"><?= $total_arts ?></div>
                        <small class="opacity-75">Artículos</small>
                    </div>
                    <div class="text-center">
                        <div class="display-6 fw-bold text-info"><?= $total_miem ?>+</div>
                        <small class="opacity-75">Miembros</small>
                    </div>
                    <div class="text-center">
                        <div class="display-6 fw-bold text-info">7</div>
                        <small class="opacity-75">Categorías</small>
                    </div>
                </div>
            </div>
        </section>

        <!-- ARTÍCULOS + SIDEBAR -->
        <section id="articulos" class="py-5">
            <div class="container">
                <div class="row g-4">
                    <!-- ARTÍCULOS -->
                    <div class="col-lg-8">
                        <!-- Filtros de categoría -->
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <a href="index.php" class="btn btn-sm <?= $cat_id==0 ? 'btn-info' : 'btn-outline-secondary' ?>">
                                Todos
                            </a>
                            <?php while ($cat = mysqli_fetch_assoc($cats_q)): ?>
                                <a href="index.php?categoria=<?= $cat['id'] ?>" 
                                   class="btn btn-sm <?= $cat_id==$cat['id'] ? 'btn-info' : 'btn-outline-secondary' ?>">
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </a>
                            <?php endwhile; ?>
                        </div>

                        <?php if (mysqli_num_rows($pubs) === 0): ?>
                            <div class="alert alert-secondary text-center py-5">
                                <i class="fas fa-newspaper fa-3x mb-3 d-block opacity-50"></i>
                                <h5>No hay artículos aún</h5>
                                <p class="mb-0">¡Vuelve pronto o <a href="index.php?page=membresias">hazte miembro</a>!</p>
                            </div>
                        <?php else: ?>
                            <div class="row g-4">
                                <?php while ($pub = mysqli_fetch_assoc($pubs)):
                                    $tiene_acceso = tieneAcceso($pub['visible_para']);
                                    $es_admin = isAdmin();
                                ?>
                                    <div class="col-md-6">
                                        <div class="card article-card h-100">
                                            <?php if (!empty($pub['imagen'])): ?>
                                                <img src="<?= htmlspecialchars(urlImagen($pub['imagen'])) ?>"
                                                     alt="<?= htmlspecialchars($pub['titulo']) ?>"
                                                     onerror="this.style.display='none'">
                                            <?php else: ?>
                                                <div class="card-img-placeholder">
                                                    <i class="fas fa-microchip"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div class="card-body d-flex flex-column">
                                                <div class="mb-2">
                                                    <span class="badge bg-info badge-categoria">
                                                        <?= htmlspecialchars($pub['categoria']) ?>
                                                    </span>
                                                    <?php if ($pub['visible_para'] !== 'todos'): ?>
                                                        <span class="badge bg-warning text-dark badge-categoria ms-1">
                                                            <i class="fas fa-crown me-1"></i><?= ucfirst($pub['visible_para']) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <h5 class="card-title fw-bold"><?= htmlspecialchars($pub['titulo']) ?></h5>
                                                <p class="card-text text-muted small flex-grow-1">
                                                    <?php if ($tiene_acceso || $es_admin): ?>
                                                        <?= htmlspecialchars(substr(strip_tags($pub['contenido']), 0, 150)) ?>…
                                                    <?php else: ?>
                                                        <span class="text-warning">
                                                            <i class="fas fa-lock me-1"></i>
                                                            Este artículo es exclusivo para miembros 
                                                            <strong><?= ucfirst($pub['visible_para']) ?></strong>.
                                                        </span>
                                                    <?php endif; ?>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                                    <small class="text-muted">
                                                        <i class="fas fa-user me-1"></i><?= htmlspecialchars($pub['autor']) ?>
                                                        &nbsp;|&nbsp;
                                                        <i class="fas fa-calendar me-1"></i>
                                                        <?= date('d/m/Y', strtotime($pub['fecha_publicacion'])) ?>
                                                    </small>
                                                    <?php if ($tiene_acceso || $es_admin): ?>
                                                        <a href="index.php?page=articulo&id=<?= $pub['id'] ?>" 
                                                           class="btn btn-info btn-sm">
                                                            Leer <i class="fas fa-arrow-right ms-1"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="index.php?page=membresias" class="btn btn-warning btn-sm">
                                                            <i class="fas fa-crown me-1"></i>Suscribirse
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- SIDEBAR -->
                    <div class="col-lg-4">
                        <!-- Miembro CTA -->
                        <?php if (!isLoggedIn()): ?>
                        <div class="sidebar-widget text-center bg-dark text-white">
                            <i class="fas fa-crown fa-2x text-warning mb-3"></i>
                            <h5>¡Únete a TechBlog MX!</h5>
                            <p class="text-muted small">Accede a artículos exclusivos y contenido premium.</p>
                            <a href="index.php?page=registro" class="btn btn-warning btn-sm w-100 mb-2">
                                <i class="fas fa-user-plus me-1"></i>Crear cuenta gratis
                            </a>
                            <a href="index.php?page=membresias" class="btn btn-outline-info btn-sm w-100">
                                <i class="fas fa-crown me-1"></i>Ver membresías
                            </a>
                        </div>
                        <?php elseif ($_SESSION['suscripcion'] === 'ninguna'): ?>
                        <div class="sidebar-widget text-center bg-dark text-white">
                            <i class="fas fa-crown fa-2x text-warning mb-3"></i>
                            <h5>Mejora tu experiencia</h5>
                            <p class="text-muted small">Desbloquea artículos exclusivos con una membresía.</p>
                            <a href="index.php?page=membresias" class="btn btn-warning btn-sm w-100">
                                <i class="fas fa-crown me-1"></i>Ver membresías desde $49 MXN
                            </a>
                        </div>
                        <?php endif; ?>

                        <!-- Artículos recientes -->
                        <div class="sidebar-widget">
                            <h5><i class="fas fa-clock me-2 text-info"></i>Recientes</h5>
                            <?php
                            $recientes = mysqli_query($conn, "SELECT b.id_blog AS id, b.titulo, b.fecha_publicacion,
                                    COALESCE(NULLIF(b.tags, ''), 'General') AS cat
                                FROM blog b
                                WHERE b.estado = 'publicada'
                                ORDER BY b.fecha_publicacion DESC LIMIT 5");
                            if (mysqli_num_rows($recientes) === 0): ?>
                                <p class="text-muted small">No hay artículos aún.</p>
                            <?php else:
                                while ($r = mysqli_fetch_assoc($recientes)): ?>
                                    <div class="d-flex gap-2 mb-3 pb-2 border-bottom">
                                        <div class="bg-info rounded p-2 d-flex align-items-center">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                        <div>
                                            <a href="index.php?page=articulo&id=<?= $r['id'] ?>" 
                                               class="text-decoration-none text-dark fw-semibold small">
                                                <?= htmlspecialchars(substr($r['titulo'], 0, 50)) ?><?= strlen($r['titulo'])>50 ? '…' : '' ?>
                                            </a>
                                            <div class="text-muted" style="font-size:0.75rem">
                                                <?= date('d/m/Y', strtotime($r['fecha_publicacion'])) ?> · <?= htmlspecialchars($r['cat']) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile;
                            endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php break;

    // ========================================================
    case 'articulo':
    // ========================================================
        $id = (int)($_GET['id'] ?? 0);
        if ($id < 1) { header('location: index.php'); exit; }

        $art_q = "SELECT b.id_blog AS id, b.titulo, b.`desc` AS contenido, b.img AS imagen,
                         COALESCE(NULLIF(b.tags, ''), 'General') AS categoria,
                         b.visible_para, b.fecha_publicacion,
                         COALESCE(u.nom_usr, 'Administrador') AS autor,
                         (SELECT c.id FROM categorias c WHERE c.nombre = b.tags LIMIT 1) AS categoria_id
                  FROM blog b
                  LEFT JOIN usuario u ON u.id_usr = b.id_autor
                  WHERE b.id_blog = '$id' LIMIT 1";
        $art_r = mysqli_query($conn, $art_q);
        if (!$art_r || mysqli_num_rows($art_r) === 0) { header('location: index.php'); exit; }
        $art = mysqli_fetch_assoc($art_r);

        // Verificar acceso
        if (!tieneAcceso($art['visible_para']) && !isAdmin()) {
            header('location: index.php?page=membresias');
            exit;
        }

        // Comentario POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
            $com = trim($_POST['comentario'] ?? '');
            if (!empty($com)) {
                $uid = (int)$_SESSION['usuario_id'];
                $stmt_com = $conn->prepare("INSERT INTO comentarios (comentario, usr_id, blog_id, estatus) VALUES (?, ?, ?, 1)");
                if ($stmt_com) {
                    $stmt_com->bind_param("sii", $com, $uid, $id);
                    $stmt_com->execute();
                    $stmt_com->close();
                }
                header("location: index.php?page=articulo&id=$id#comentarios");
                exit;
            }
        }

        // Cargar comentarios
        $coms_q = mysqli_query($conn, "SELECT c.*, u.nom_usr AS nombre FROM comentarios c
            JOIN usuario u ON u.id_usr = c.usr_id
            WHERE c.blog_id = '$id' AND c.estatus = 1
            ORDER BY c.fecha DESC");
        ?>
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                            <li class="breadcrumb-item">
                                <?php if (!empty($art['categoria_id'])): ?>
                                    <a href="index.php?categoria=<?= (int)$art['categoria_id'] ?>"><?= htmlspecialchars($art['categoria']) ?></a>
                                <?php else: ?>
                                    <a href="index.php"><?= htmlspecialchars($art['categoria']) ?></a>
                                <?php endif; ?>
                            </li>
                            <li class="breadcrumb-item active"><?= htmlspecialchars(substr($art['titulo'],0,40)) ?>…</li>
                        </ol>
                    </nav>

                    <article class="bg-white rounded-4 shadow-sm p-4 p-md-5">
                        <div class="mb-3">
                            <span class="badge bg-info"><?= htmlspecialchars($art['categoria']) ?></span>
                            <?php if ($art['visible_para'] !== 'todos'): ?>
                                <span class="badge bg-warning text-dark ms-2">
                                    <i class="fas fa-crown me-1"></i><?= ucfirst($art['visible_para']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <h1 class="fw-bold mb-3"><?= htmlspecialchars($art['titulo']) ?></h1>
                        <div class="text-muted mb-4 d-flex flex-wrap gap-3">
                            <span><i class="fas fa-user me-1"></i><?= htmlspecialchars($art['autor']) ?></span>
                            <span><i class="fas fa-calendar me-1"></i><?= date('d \d\e F, Y', strtotime($art['fecha_publicacion'])) ?></span>
                        </div>

                        <?php if (!empty($art['imagen'])): ?>
                            <img src="<?= htmlspecialchars(urlImagen($art['imagen'])) ?>"
                                 alt="<?= htmlspecialchars($art['titulo']) ?>"
                                 class="img-fluid rounded-3 mb-4 w-100" style="max-height:400px;object-fit:cover"
                                 onerror="this.style.display='none'">
                        <?php endif; ?>

                        <div class="article-content">
                            <?= nl2br(htmlspecialchars($art['contenido'])) ?>
                        </div>
                    </article>

                    <!-- COMENTARIOS -->
                    <div id="comentarios" class="mt-5">
                        <h4 class="fw-bold mb-4">
                            <i class="fas fa-comments me-2 text-info"></i>
                            Comentarios (<?= mysqli_num_rows($coms_q) ?>)
                        </h4>

                        <?php if (isLoggedIn()): ?>
                            <form method="POST" action="index.php?page=articulo&id=<?= $id ?>#comentarios" class="bg-white rounded-4 shadow-sm p-4 mb-4">
                                <h6 class="fw-bold mb-3">Deja tu comentario</h6>
                                <div class="mb-3">
                                    <textarea name="comentario" class="form-control" rows="3" 
                                              placeholder="Escribe tu comentario…" maxlength="500" data-counter required></textarea>
                                </div>
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-paper-plane me-2"></i>Publicar comentario
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-secondary mb-4">
                                <i class="fas fa-info-circle me-2"></i>
                                <a href="index.php?page=login">Inicia sesión</a> para dejar un comentario.
                            </div>
                        <?php endif; ?>

                        <?php if (mysqli_num_rows($coms_q) === 0): ?>
                            <p class="text-muted text-center py-3">Sé el primero en comentar.</p>
                        <?php else: ?>
                            <?php while ($com = mysqli_fetch_assoc($coms_q)): ?>
                                <div class="comment-item">
                                    <div class="d-flex justify-content-between mb-1">
                                        <strong><i class="fas fa-user-circle me-1 text-info"></i><?= htmlspecialchars($com['nombre']) ?></strong>
                                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($com['fecha'])) ?></small>
                                    </div>
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($com['comentario'])) ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- SIDEBAR -->
                <div class="col-lg-4">
                    <div class="sidebar-widget">
                        <h5><i class="fas fa-tags me-2 text-info"></i>Categorías</h5>
                        <?php
                        $cats_art = mysqli_query($conn, "SELECT c.*, COUNT(b.id_blog) AS total
                            FROM categorias c
                            LEFT JOIN blog b ON b.tags = c.nombre AND b.estado = 'publicada'
                            GROUP BY c.id ORDER BY total DESC");
                        while ($cat_a = mysqli_fetch_assoc($cats_art)): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <a href="index.php?categoria=<?= $cat_a['id'] ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($cat_a['nombre']) ?>
                                </a>
                                <span class="badge bg-secondary"><?= $cat_a['total'] ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php if (!isLoggedIn() || $_SESSION['suscripcion'] === 'ninguna'): ?>
                    <div class="sidebar-widget bg-dark text-white text-center">
                        <i class="fas fa-crown fa-2x text-warning mb-3"></i>
                        <h5>Contenido Exclusivo</h5>
                        <p class="text-muted small">Desbloquea todo el contenido premium con una membresía.</p>
                        <a href="index.php?page=membresias" class="btn btn-warning btn-sm w-100">
                            Ver membresías
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php break;

    // ========================================================
    case 'membresias':
    // ========================================================
        $planes = mysqli_query($conn, "SELECT * FROM planes ORDER BY precio ASC");
        $suscripcion_actual = $_SESSION['suscripcion'] ?? 'ninguna';
        ?>
        <!-- Header -->
        <div class="bg-dark text-white py-5 text-center">
            <div class="container">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                    <i class="fas fa-crown me-1"></i>Membresías
                </span>
                <h1 class="fw-bold">Elige tu plan</h1>
                <p class="lead opacity-75 mb-0">Accede a contenido exclusivo y apoya al blog</p>
            </div>
        </div>

        <div class="container py-5">
            <!-- Plan gratuito -->
            <div class="row g-4 justify-content-center mb-5">
                <!-- Free -->
                <div class="col-lg-4 col-md-6">
                    <div class="card plan-card border-secondary h-100">
                        <div class="plan-header bg-secondary text-white">
                            <h4 class="fw-bold mb-1"><i class="fas fa-user me-2"></i>Gratis</h4>
                            <div class="plan-price">$<sup></sup>0<sub>/mes</sub></div>
                        </div>
                        <div class="card-body p-4">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Lectura de artículos públicos</li>
                                <li><i class="fas fa-check text-success me-2"></i>Registro y cuenta gratuita</li>
                                <li><i class="fas fa-times text-danger me-2"></i>Artículos exclusivos</li>
                                <li><i class="fas fa-times text-danger me-2"></i>Sin anuncios</li>
                                <li><i class="fas fa-times text-danger me-2"></i>Reportes PDF</li>
                            </ul>
                            <?php if (!isLoggedIn()): ?>
                                <a href="index.php?page=registro" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-user-plus me-2"></i>Registrarse gratis
                                </a>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary w-100" disabled>Plan actual</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php while ($plan = mysqli_fetch_assoc($planes)):
                    $es_actual = ($suscripcion_actual === $plan['nivel']);
                    $color = $plan['nivel'] === 'premium' ? 'warning' : 'info';
                    $icono = $plan['nivel'] === 'premium' ? 'fa-gem' : 'fa-star';
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card plan-card border-<?= $color ?> h-100 <?= $plan['nivel']==='premium' ? 'shadow-lg' : '' ?>">
                        <?php if ($plan['nivel'] === 'premium'): ?>
                            <div class="position-absolute top-0 start-50 translate-middle">
                                <span class="badge bg-warning text-dark px-3 py-2">⭐ Más popular</span>
                            </div>
                        <?php endif; ?>
                        <div class="plan-header bg-<?= $color ?> <?= $color==='warning' ? 'text-dark' : 'text-white' ?>">
                            <h4 class="fw-bold mb-1">
                                <i class="fas <?= $icono ?> me-2"></i><?= htmlspecialchars($plan['nombre']) ?>
                            </h4>
                            <div class="plan-price">
                                $<?= number_format($plan['precio'], 0) ?><sub> MXN/mes</sub>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-3"><?= htmlspecialchars($plan['descripcion']) ?></p>
                            <ul class="list-unstyled mb-4">
                                <li><i class="fas fa-check text-success me-2"></i>Todo lo del plan Gratis</li>
                                <?php if ($plan['nivel'] === 'basica'): ?>
                                    <li><i class="fas fa-check text-success me-2"></i>Artículos básicos exclusivos</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Newsletter mensual</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Sin anuncios</li>
                                    <li><i class="fas fa-times text-danger me-2"></i>Artículos premium</li>
                                    <li><i class="fas fa-times text-danger me-2"></i>Reportes PDF</li>
                                <?php else: ?>
                                    <li><i class="fas fa-check text-success me-2"></i>Todos los artículos exclusivos</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Newsletter mensual</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Sin anuncios</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Reportes PDF</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Soporte prioritario</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Acceso anticipado</li>
                                <?php endif; ?>
                            </ul>

                            <?php if ($es_actual): ?>
                                <button class="btn btn-<?= $color ?> w-100" disabled>
                                    <i class="fas fa-check me-2"></i>¡Tu plan actual!
                                </button>
                            <?php elseif (!isLoggedIn()): ?>
                                <a href="index.php?page=login" class="btn btn-<?= $color ?> w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i>Inicia sesión para suscribirte
                                </a>
                            <?php else: ?>
                            <form method="POST">
                                <input type="hidden" name="accion" value="agregar_carrito">
                                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                <button class="btn btn-<?= $color ?> w-100" type="submit">
                                    <i class="fas fa-shopping-cart me-2"></i>Agregar al carrito
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <!-- FAQ -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h4 class="fw-bold text-center mb-4">Preguntas frecuentes</h4>
                    <div class="accordion" id="faqAcc">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    ¿Cómo funciona el pago?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
                                <div class="accordion-body">Procesamos pagos de forma segura a través de PayPal. Puedes pagar con tu cuenta PayPal o con tarjeta de crédito/débito.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    ¿Puedo cancelar mi suscripción?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                                <div class="accordion-body">Sí, puedes cancelar en cualquier momento desde tu cuenta. Mantendrás el acceso hasta el fin del período pagado.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    ¿Puedo cambiar de plan?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                                <div class="accordion-body">Sí, puedes actualizar o degradar tu plan cuando quieras. Los cambios aplican en el siguiente ciclo de facturación.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php break;

    // ========================================================
    case 'carrito':
        $plan_id = (int)($_SESSION['carrito_plan'] ?? 0);
        $plan = null;
        if ($plan_id > 0) {
            $plan_q = mysqli_query($conn, "SELECT * FROM planes WHERE id = $plan_id LIMIT 1");
            $plan = $plan_q ? mysqli_fetch_assoc($plan_q) : null;
        }
        ?>
        <div class="container py-5">
            <h1 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2"></i>Carrito</h1>
            <?php if (!$plan): ?>
                <div class="alert alert-info">Tu carrito está vacío. <a href="index.php?page=membresias">Ver membresías</a>.</div>
            <?php else: ?>
                <div class="card shadow-sm"><div class="card-body d-flex justify-content-between align-items-center">
                    <div><h4 class="mb-1"><?= htmlspecialchars($plan['nombre']) ?></h4><span class="text-muted"><?= htmlspecialchars($plan['descripcion']) ?></span></div>
                    <div class="text-end"><strong class="fs-4">$<?= number_format($plan['precio'], 2) ?> MXN</strong><br><a class="btn btn-sm btn-outline-danger mt-2" href="index.php?page=carrito&quitar=1">Quitar</a></div>
                </div></div>
                <div class="text-end mt-4"><a class="btn btn-warning" href="index.php?page=pago&plan_id=<?= $plan['id'] ?>">Continuar al pago</a></div>
            <?php endif; ?>
        </div>
        <?php break;

    case 'pago':
    // ========================================================
        requireLogin();
        $plan_id = (int)($_GET['plan_id'] ?? 0);
        if ($plan_id < 1) { header('location: index.php?page=membresias'); exit; }

        $plan_q = mysqli_query($conn, "SELECT * FROM planes WHERE id = '$plan_id' LIMIT 1");
        if (mysqli_num_rows($plan_q) === 0) { header('location: index.php?page=membresias'); exit; }
        $plan = mysqli_fetch_assoc($plan_q);

        $iva = $plan['precio'] * 0.16;
        $total = $plan['precio'] + $iva;
        $total_fmt = number_format($total, 2, '.', '');
        ?>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-header bg-dark text-white text-center rounded-top-4 py-4">
                            <i class="fab fa-paypal fa-2x mb-2"></i>
                            <h4 class="mb-0 fw-bold">Finalizar suscripción</h4>
                        </div>
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <span class="badge bg-info px-3 py-2 fs-6">
                                    <?= htmlspecialchars($plan['nombre']) ?>
                                </span>
                                <p class="text-muted mt-2 mb-0">
                                    <?= htmlspecialchars($plan['descripcion']) ?>
                                </p>
                            </div>

                            <!-- Resumen -->
                            <div class="bg-light rounded-3 p-3 mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Membresía</span>
                                    <strong>$<?= number_format($plan['precio'], 2) ?> MXN</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-muted small">
                                    <span>IVA (16%)</span>
                                    <span>$<?= number_format($iva, 2) ?> MXN</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>Total a pagar</span>
                                    <span class="text-info fs-5">$<?= number_format($total, 2) ?> MXN</span>
                                </div>
                            </div>

                            <div class="text-center text-muted small mb-3">
                                <i class="fas fa-lock me-1"></i>Pago seguro procesado por PayPal
                            </div>

                            <!-- Botón PayPal -->
                            <div id="paypal-button-container"></div>

                            <div class="text-center mt-3">
                                <a href="index.php?page=membresias" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Volver a membresías
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PayPal SDK -->
        <script src="https://www.paypal.com/sdk/js?client-id=test&currency=MXN"></script>
        <script>
        paypal.Buttons({
            style: { color: 'blue', shape: 'pill', label: 'pay', size: 'large' },
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        description: '<?= addslashes($plan['nombre']) ?>',
                        amount: { value: '<?= $total_fmt ?>' }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(detalles) {
                    console.log('Pago aprobado:', detalles);
                    window.location.href = 'php/pago_completado.php?orderID=' + data.orderID + '&plan_id=<?= $plan_id ?>';
                });
            },
            onCancel: function(data) {
                alert('Pago cancelado. Puedes intentarlo nuevamente.');
            },
            onError: function(err) {
                console.error('Error PayPal:', err);
                alert('Ocurrió un error con el pago. Intenta de nuevo.');
            }
        }).render('#paypal-button-container');
        </script>

        <?php break;

    // ========================================================
    case 'mi_cuenta':
    // ========================================================
        requireLogin();
        $uid = (int)$_SESSION['usuario_id'];
        $user_q = mysqli_query($conn, "SELECT u.id_usr AS id, u.nom_usr AS nombre, u.mail AS correo,
                COALESCE((SELECT pl.nivel FROM suscripciones s
                          JOIN planes pl ON pl.id = s.plan_id
                          WHERE s.usuario_id = u.id_usr AND s.estado = 'completado'
                          ORDER BY s.fecha_inicio DESC LIMIT 1), 'ninguna') AS suscripcion
            FROM usuario u WHERE u.id_usr = '$uid' LIMIT 1");
        $user = mysqli_fetch_assoc($user_q);

        $subs_q = mysqli_query($conn, "SELECT s.*, p.nombre AS plan 
            FROM suscripciones s JOIN planes p ON p.id = s.plan_id 
            WHERE s.usuario_id = '$uid' ORDER BY s.fecha_inicio DESC LIMIT 10");
        ?>
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                        <div class="mb-3">
                            <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                 style="width:80px;height:80px">
                                <i class="fas fa-user fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold"><?= htmlspecialchars($user['nombre']) ?></h4>
                        <p class="text-muted small"><?= htmlspecialchars($user['correo']) ?></p>
                        <span class="badge <?= $user['suscripcion']==='premium' ? 'bg-warning text-dark' : ($user['suscripcion']==='basica' ? 'bg-info' : 'bg-secondary') ?> fs-6 px-3 py-2">
                            <i class="fas fa-crown me-1"></i>
                            <?= $user['suscripcion'] === 'ninguna' ? 'Sin membresía' : ucfirst($user['suscripcion']) ?>
                        </span>
                        <?php if ($user['suscripcion'] === 'ninguna'): ?>
                            <a href="index.php?page=membresias" class="btn btn-warning mt-3 w-100">
                                <i class="fas fa-crown me-2"></i>Obtener membresía
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-8">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-history me-2 text-info"></i>Historial de suscripciones
                    </h4>
                    <?php if (mysqli_num_rows($subs_q) === 0): ?>
                        <div class="alert alert-secondary">
                            <i class="fas fa-info-circle me-2"></i>
                            No tienes suscripciones registradas.
                            <a href="index.php?page=membresias" class="alert-link">Ver membresías</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Plan</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>Vence</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while ($sub = mysqli_fetch_assoc($subs_q)): ?>
                                    <tr>
                                        <td><span class="fw-semibold"><?= htmlspecialchars($sub['plan']) ?></span></td>
                                        <td>$<?= number_format($sub['monto'], 2) ?> MXN</td>
                                        <td>
                                            <span class="badge <?= $sub['estado']==='completado' ? 'bg-success' : ($sub['estado']==='cancelado' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                                <?= ucfirst($sub['estado']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($sub['fecha_inicio'])) ?></td>
                                        <td><?= $sub['fecha_fin'] ? date('d/m/Y', strtotime($sub['fecha_fin'])) : '—' ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al inicio
                    </a>
                </div>
            </div>
        </div>

        <?php break;

    // ========================================================
    case 'login':
    // ========================================================
        ?>
        <div class="bg-dark py-5" style="min-height:80vh;display:flex;align-items:center;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 col-md-7">
                        <div class="card auth-card">
                            <div class="card-header bg-info text-white text-center">
                                <i class="fas fa-sign-in-alt fa-2x mb-2"></i>
                                <h4 class="mb-0 fw-bold">Iniciar Sesión</h4>
                                <small>TechBlog MX</small>
                            </div>
                            <div class="card-body p-4">
                                <form action="php/login.php" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-envelope me-1"></i>Correo electrónico
                                        </label>
                                        <input type="email" name="correo" class="form-control" 
                                               placeholder="tu@correo.com" required autofocus>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-lock me-1"></i>Contraseña
                                        </label>
                                        <input type="password" name="contrasena" class="form-control" 
                                               placeholder="••••••••" required>
                                    </div>
                                    <button type="submit" class="btn btn-info w-100 py-2">
                                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                                    </button>
                                </form>
                                <hr>
                                <div class="text-center">
                                    <small>¿No tienes cuenta? 
                                        <a href="index.php?page=registro" class="text-info fw-semibold">Regístrate</a>
                                    </small>
                                </div>
                                <div class="mt-3 p-3 bg-light rounded small text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    <strong>Demo admin:</strong> admin@blogtec.com / admin123
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php break;

    // ========================================================
    case 'registro':
    // ========================================================
        ?>
        <div class="bg-dark py-5" style="min-height:80vh;display:flex;align-items:center;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 col-md-7">
                        <div class="card auth-card">
                            <div class="card-header bg-info text-white text-center">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <h4 class="mb-0 fw-bold">Crear Cuenta</h4>
                                <small>TechBlog MX — Registro gratuito</small>
                            </div>
                            <div class="card-body p-4">
                                <form action="php/registro.php" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="reg-nombre">
                                            <i class="fas fa-id-card me-1" aria-hidden="true"></i>Nombre completo
                                        </label>
                                        <input type="text" id="reg-nombre" name="nombre" class="form-control"
                                               placeholder="Tu nombre" required autocomplete="name"
                                               aria-required="true">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="reg-correo">
                                            <i class="fas fa-envelope me-1" aria-hidden="true"></i>Correo electrónico
                                        </label>
                                        <input type="email" id="reg-correo" name="correo" class="form-control"
                                               placeholder="tu@correo.com" required autocomplete="email"
                                               aria-required="true" aria-describedby="reg-correo-ayuda">
                                        <div id="reg-correo-ayuda" class="form-text">
                                            Lo usarás para iniciar sesión.
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="reg-password">
                                            <i class="fas fa-lock me-1" aria-hidden="true"></i>Contraseña
                                        </label>
                                        <input type="password" id="reg-password" name="contrasena" class="form-control"
                                               placeholder="Mínimo 6 caracteres" required minlength="6"
                                               autocomplete="new-password" aria-required="true"
                                               aria-describedby="reg-password-ayuda">
                                        <div id="reg-password-ayuda" class="form-text">
                                            Mínimo 6 caracteres. No compartas tu contraseña con nadie.
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="reg-confirmar">
                                            <i class="fas fa-lock me-1" aria-hidden="true"></i>Confirmar contraseña
                                        </label>
                                        <input type="password" id="reg-confirmar" name="confirmar" class="form-control"
                                               placeholder="Repite tu contraseña" required minlength="6"
                                               autocomplete="new-password" aria-required="true">
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                   id="reg-acepta" name="acepta_terminos" required>
                                            <label class="form-check-label" for="reg-acepta">
                                                Acepto los
                                            </label>
                                        </div>
                                        <button type="button" class="btn btn-link p-0 align-baseline"
                                                data-bs-toggle="modal" data-bs-target="#modalTerminos"
                                                aria-haspopup="dialog">
                                            términos y condiciones
                                        </button>
                                    </div>
                                    <button type="submit" class="btn btn-info w-100 py-2">
                                        <i class="fas fa-user-plus me-2" aria-hidden="true"></i>Registrarse
                                    </button>
                                </form>
                                <hr>
                                <div class="text-center">
                                    <small>¿Ya tienes cuenta? 
                                        <a href="index.php?page=login" class="text-info fw-semibold">Iniciar Sesión</a>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de términos y condiciones -->
        <div class="modal fade" id="modalTerminos" tabindex="-1"
             aria-labelledby="modalTerminosTitulo" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="modalTerminosTitulo">
                            <i class="fas fa-file-contract me-2" aria-hidden="true"></i>
                            Términos y condiciones
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3">
                            Al crear una cuenta en TechBlog MX aceptas las siguientes condiciones:
                        </p>
                        <ol class="ps-3">
                            <li class="mb-2">
                                <strong>Uso de tus datos.</strong>
                                Solo pedimos tu nombre y correo electrónico para crear y proteger tu cuenta.
                                No vendemos ni compartimos tu información con terceros.
                            </li>
                            <li class="mb-2">
                                <strong>Contraseña.</strong>
                                Tu contraseña se guarda cifrada. No la compartas con nadie; tú eres
                                responsable del uso de tu cuenta.
                            </li>
                            <li class="mb-2">
                                <strong>Contenido.</strong>
                                Los comentarios y publicaciones deben ser respetuosos y originales.
                                No se permite contenido ofensivo, spam ni material con derechos de autor.
                            </li>
                            <li class="mb-2">
                                <strong>Uso educativo.</strong>
                                TechBlog MX es un proyecto escolar. La información publicada es con fines
                                educativos y no sustituye asesoría profesional.
                            </li>
                            <li class="mb-2">
                                <strong>Cambios.</strong>
                                Podemos actualizar estos términos para mejorar el servicio. Los cambios
                                se avisarán en esta misma página.
                            </li>
                        </ol>
                        <p class="mb-0 small opacity-75">
                            Si no estás de acuerdo con estas condiciones, no crees una cuenta.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" data-bs-dismiss="modal">
                            Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <?php break;
}
?>

<!-- ==================== FOOTER ==================== -->
<footer class="mt-5">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-3">
                    <i class="fas fa-microchip me-2"></i>Tech<span>Blog</span> MX
                </div>
                <p class="small opacity-75">
                    Tu fuente de noticias, análisis y tutoriales sobre tecnología. 
                    Únete a nuestra comunidad de apasionados tech.
                </p>
            </div>
            <div class="col-lg-2">
                <h5>Navegación</h5>
                <ul class="list-unstyled small">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="index.php?page=membresias">Membresías</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="index.php?page=mi_cuenta">Mi Cuenta</a></li>
                    <?php else: ?>
                        <li><a href="index.php?page=login">Iniciar Sesión</a></li>
                        <li><a href="index.php?page=registro">Registro</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5>Categorías</h5>
                <ul class="list-unstyled small">
                    <?php
                    $cats_footer = mysqli_query($conn, "SELECT * FROM categorias LIMIT 5");
                    while ($cf = mysqli_fetch_assoc($cats_footer)):
                    ?>
                        <li><a href="index.php?categoria=<?= $cf['id'] ?>"><?= htmlspecialchars($cf['nombre']) ?></a></li>
                    <?php endwhile; ?>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5>Membresías</h5>
                <ul class="list-unstyled small">
                    <li><a href="index.php?page=membresias">Plan Básico — $49 MXN/mes</a></li>
                    <li><a href="index.php?page=membresias">Plan Premium — $99 MXN/mes</a></li>
                </ul>
                <div class="mt-3 d-flex gap-3">
                    <a href="#" class="text-info" aria-label="Twitter de TechBlog MX"><i class="fab fa-twitter fa-lg" aria-hidden="true"></i></a>
                    <a href="#" class="text-info" aria-label="Instagram de TechBlog MX"><i class="fab fa-instagram fa-lg" aria-hidden="true"></i></a>
                    <a href="#" class="text-info" aria-label="YouTube de TechBlog MX"><i class="fab fa-youtube fa-lg" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center py-3 small opacity-50">
            &copy; <?= date('Y') ?> TechBlog MX. Proyecto educativo — Programación de Apps Web.
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- JS propio -->
<script src="assets/js/main.js"></script>

</body>
</html>
