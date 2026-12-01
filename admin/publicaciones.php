<?php
// admin/publicaciones.php — CRUD de publicaciones
session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

$exito = $_GET['exito'] ?? '';
$error = $_GET['error'] ?? '';

// Búsqueda/filtro
$buscar   = trim($_GET['buscar'] ?? '');
$cat_fil  = (int)($_GET['categoria'] ?? 0);

$where = "WHERE 1=1";
if (!empty($buscar)) {
    $b = mysqli_real_escape_string($conn, $buscar);
    $where .= " AND (b.titulo LIKE '%$b%' OR b.`desc` LIKE '%$b%')";
}
if ($cat_fil > 0) {
    $where .= " AND b.tags = (SELECT nombre FROM categorias WHERE id = '$cat_fil' LIMIT 1)";
}

$pubs = mysqli_query($conn, "SELECT b.id_blog AS id, b.titulo, b.`desc` AS contenido, b.img AS imagen,
        COALESCE(NULLIF(b.tags, ''), 'General') AS categoria, b.visible_para,
        b.fecha_publicacion, COALESCE(u.nom_usr, 'Administrador') AS autor
    FROM blog b
    LEFT JOIN usuario u ON u.id_usr = b.id_autor
    $where
    ORDER BY b.fecha_publicacion DESC");

$cats = mysqli_query($conn, "SELECT * FROM categorias ORDER BY nombre");
$active_page = 'publicaciones';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicaciones — TechBlog MX Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/vapor/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estilos.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-light">

<div class="d-flex" style="min-height:100vh;">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">Publicaciones</h2>
                <small class="text-muted">Gestiona los artículos del blog</small>
            </div>
            <a href="nueva_publicacion.php" class="btn btn-info">
                <i class="fas fa-plus me-2"></i>Nueva publicación
            </a>
        </div>

        <?php if ($exito === 'pub_creada'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>Publicación creada exitosamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($exito === 'pub_editada'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>Publicación actualizada correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($exito === 'pub_eliminada'): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="fas fa-trash me-2"></i>Publicación eliminada.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filtros -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Buscar</label>
                        <input type="text" name="buscar" class="form-control" 
                               placeholder="Buscar por título o contenido…"
                               value="<?= htmlspecialchars($buscar) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Categoría</label>
                        <select name="categoria" class="form-select">
                            <option value="">Todas las categorías</option>
                            <?php while ($cat = mysqli_fetch_assoc($cats)): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat_fil==$cat['id']?'selected':'' ?>>
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-info w-100">
                            <i class="fas fa-search me-2"></i>Filtrar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">
                    <i class="fas fa-newspaper me-2 text-info"></i>
                    <?= mysqli_num_rows($pubs) ?> publicaciones
                    <?= !empty($buscar) ? " — búsqueda: \"$buscar\"" : '' ?>
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Acceso</th>
                                <th>Autor</th>
                                <th>Fecha</th>
                                <th style="width:120px">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($pubs) === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-search fa-2x mb-2 d-block opacity-50"></i>
                                    No se encontraron publicaciones.
                                </td>
                            </tr>
                        <?php else:
                            $n = 1;
                            while ($pub = mysqli_fetch_assoc($pubs)): ?>
                            <tr>
                                <td class="text-muted small"><?= $n++ ?></td>
                                <td>
                                    <div class="fw-semibold">
                                        <?= htmlspecialchars(substr($pub['titulo'],0,55)) ?><?= strlen($pub['titulo'])>55?'…':'' ?>
                                    </div>
                                    <?php if ($pub['imagen']): ?>
                                        <span class="badge bg-secondary" style="font-size:0.65rem">
                                            <i class="fas fa-image me-1"></i>Con imagen
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-info"><?= htmlspecialchars($pub['categoria']) ?></span></td>
                                <td>
                                    <?php $visColor = $pub['visible_para']==='todos'?'secondary':($pub['visible_para']==='premium'?'warning':'primary'); ?>
                                    <span class="badge bg-<?= $visColor ?> <?= $visColor==='warning'?'text-dark':'' ?>">
                                        <?= $pub['visible_para']==='todos'?'🌐 Público':($pub['visible_para']==='premium'?'💎 Premium':'⭐ Básica') ?>
                                    </span>
                                </td>
                                <td><small><?= htmlspecialchars($pub['autor']) ?></small></td>
                                <td><small><?= date('d/m/Y', strtotime($pub['fecha_publicacion'])) ?></small></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="../index.php?page=articulo&id=<?= $pub['id'] ?>" 
                                           target="_blank"
                                           class="btn btn-outline-info btn-sm" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="editar_publicacion.php?id=<?= $pub['id'] ?>" 
                                           class="btn btn-outline-warning btn-sm" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="eliminar_publicacion.php?id=<?= $pub['id'] ?>" 
                                           class="btn btn-outline-danger btn-sm btn-eliminar" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
