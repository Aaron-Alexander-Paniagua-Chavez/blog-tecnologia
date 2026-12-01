<?php
// admin/comentarios.php — Moderación de comentarios de la web
session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $accion = $_POST['accion'] ?? '';

    if ($id > 0) {
        if ($accion === 'aprobar') {
            mysqli_query($conn, "UPDATE comentarios SET estatus = 1 WHERE id_com = '$id'");
            $mensaje = 'aprobado';
        } elseif ($accion === 'ocultar') {
            mysqli_query($conn, "UPDATE comentarios SET estatus = 0 WHERE id_com = '$id'");
            $mensaje = 'ocultado';
        } elseif ($accion === 'eliminar') {
            mysqli_query($conn, "DELETE FROM comentarios WHERE id_com = '$id'");
            $mensaje = 'eliminado';
        }
    }

    header('location: comentarios.php?mensaje=' . urlencode($mensaje));
    exit;
}

$mensaje = $_GET['mensaje'] ?? '';

$visibles = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM comentarios WHERE estatus = 1"))[0];
$ocultos  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM comentarios WHERE estatus = 0"))[0];

$comentarios = mysqli_query($conn, "SELECT c.id_com, c.comentario, c.fecha, c.estatus,
        u.nom_usr AS autor, u.mail AS correo,
        b.titulo AS publicacion, b.id_blog
    FROM comentarios c
    JOIN usuario u ON u.id_usr = c.usr_id
    JOIN blog b ON b.id_blog = c.blog_id
    ORDER BY c.fecha DESC");

$active_page = 'comentarios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentarios — TechBlog MX Admin</title>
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
                <h2 class="fw-bold mb-0">Comentarios</h2>
                <small class="text-muted">Revisa, oculta o elimina los comentarios del blog</small>
            </div>
            <div class="d-flex gap-2">
                <span class="badge bg-success align-self-center">
                    <i class="fas fa-eye me-1"></i><?= $visibles ?> <?= $visibles === 1 ? 'visible' : 'visibles' ?>
                </span>
                <span class="badge bg-secondary align-self-center">
                    <i class="fas fa-eye-slash me-1"></i><?= $ocultos ?> <?= $ocultos === 1 ? 'oculto' : 'ocultos' ?>
                </span>
            </div>
        </div>

        <?php if ($mensaje === 'aprobado'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>Comentario visible de nuevo.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($mensaje === 'ocultado'): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="fas fa-eye-slash me-2"></i>Comentario ocultado del blog.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($mensaje === 'eliminado'): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-trash me-2"></i>Comentario eliminado permanentemente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-comments me-2 text-info"></i>
                <?= mysqli_num_rows($comentarios) ?> comentarios en total
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Autor</th>
                                <th>Comentario</th>
                                <th>Publicación</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th style="width:170px">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($comentarios) === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-comment-slash fa-2x mb-2 d-block opacity-50"></i>
                                    Todavía no hay comentarios.
                                </td>
                            </tr>
                        <?php else:
                            $n = 1;
                            while ($c = mysqli_fetch_assoc($comentarios)): ?>
                            <tr>
                                <td class="text-muted small"><?= $n++ ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($c['autor']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($c['correo']) ?></small>
                                </td>
                                <td style="max-width:340px">
                                    <span title="<?= htmlspecialchars($c['comentario']) ?>">
                                        <?= htmlspecialchars(substr($c['comentario'], 0, 140)) ?><?= strlen($c['comentario']) > 140 ? '…' : '' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="../index.php?page=articulo&id=<?= (int)$c['id_blog'] ?>"
                                       target="_blank" class="text-decoration-none">
                                        <?= htmlspecialchars(substr($c['publicacion'], 0, 40)) ?><?= strlen($c['publicacion']) > 40 ? '…' : '' ?>
                                    </a>
                                </td>
                                <td><small><?= date('d/m/Y H:i', strtotime($c['fecha'])) ?></small></td>
                                <td>
                                    <span class="badge <?= (int)$c['estatus'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= (int)$c['estatus'] === 1 ? 'Visible' : 'Oculto' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= (int)$c['id_com'] ?>">
                                            <?php if ((int)$c['estatus'] === 1): ?>
                                                <input type="hidden" name="accion" value="ocultar">
                                                <button type="submit" class="btn btn-outline-warning btn-sm"
                                                        title="Ocultar comentario">
                                                    <i class="fas fa-eye-slash"></i>
                                                </button>
                                            <?php else: ?>
                                                <input type="hidden" name="accion" value="aprobar">
                                                <button type="submit" class="btn btn-outline-success btn-sm"
                                                        title="Mostrar comentario">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                        <form method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este comentario permanentemente?');">
                                            <input type="hidden" name="id" value="<?= (int)$c['id_com'] ?>">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    title="Eliminar comentario">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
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
