<?php

// admin/dashboard.php — Panel principal del administrador
session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

// Estadísticas
$total_usuarios   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM usuario"))[0];
$total_pubs       = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM blog"))[0];
$total_subs       = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM suscripciones WHERE estado='completado'"))[0];
$ingresos_res     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(monto) AS total FROM suscripciones WHERE estado='completado'"));
$ingresos_total   = $ingresos_res['total'] ?? 0;

// Publicaciones recientes
$pubs_recientes = mysqli_query($conn, "SELECT b.id_blog AS id, b.titulo,
        COALESCE(NULLIF(b.tags, ''), 'General') AS categoria,
        b.fecha_publicacion, b.visible_para
    FROM blog b
    ORDER BY b.fecha_publicacion DESC LIMIT 5");

// Suscripciones recientes
$subs_recientes = mysqli_query($conn, "SELECT s.*, u.nom_usr AS nombre, u.mail AS correo, pl.nombre AS plan
    FROM suscripciones s
    JOIN usuario u ON u.id_usr = s.usuario_id
    JOIN planes pl ON pl.id = s.plan_id
    ORDER BY s.fecha_inicio DESC LIMIT 5");

$active_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin — TechBlog MX</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/vapor/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estilos.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-light">

<div class="d-flex" style="min-height:100vh;">

    <!-- ============ SIDEBAR ============ -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- ============ MAIN ============ -->
    <main class="flex-grow-1 p-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">Dashboard</h2>
                <small class="text-muted">Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></small>
            </div>
            <div class="d-flex gap-2">
                <a href="nueva_publicacion.php" class="btn btn-info">
                    <i class="fas fa-plus me-2"></i>Nueva publicación
                </a>
                <a href="<?= BASE_URL ?>php/reporte_pdf.php" target="_blank" class="btn btn-outline-danger">
                    <i class="fas fa-file-pdf me-2"></i>Reporte PDF
                </a>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="row g-4 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3 bg-info bg-opacity-10">
                            <i class="fas fa-users fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold"><?= $total_usuarios ?></div>
                            <div class="text-muted small">Usuarios registrados</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3 bg-success bg-opacity-10">
                            <i class="fas fa-newspaper fa-2x text-success"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold"><?= $total_pubs ?></div>
                            <div class="text-muted small">Publicaciones</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                            <i class="fas fa-crown fa-2x text-warning"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold"><?= $total_subs ?></div>
                            <div class="text-muted small">Suscripciones activas</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stat-card border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3 bg-danger bg-opacity-10">
                            <i class="fas fa-dollar-sign fa-2x text-danger"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold">$<?= number_format($ingresos_total, 0) ?></div>
                            <div class="text-muted small">Ingresos totales (MXN)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLAS -->
        <div class="row g-4">
            <!-- Publicaciones recientes -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">
                            <i class="fas fa-newspaper me-2 text-info"></i>Publicaciones recientes
                        </h6>
                        <a href="publicaciones.php" class="btn btn-outline-info btn-sm">Ver todas</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Título</th>
                                        <th>Categoría</th>
                                        <th>Acceso</th>
                                        <th>Fecha</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (mysqli_num_rows($pubs_recientes) === 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            No hay publicaciones aún. 
                                            <a href="nueva_publicacion.php">Crear la primera</a>
                                        </td>
                                    </tr>
                                <?php else:
                                    while ($pub = mysqli_fetch_assoc($pubs_recientes)): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">
                                                <?= htmlspecialchars(substr($pub['titulo'],0,40)) ?><?= strlen($pub['titulo'])>40?'…':'' ?>
                                            </span>
                                        </td>
                                        <td><span class="badge bg-info"><?= htmlspecialchars($pub['categoria']) ?></span></td>
                                        <td>
                                            <span class="badge <?= $pub['visible_para']==='todos' ? 'bg-secondary' : ($pub['visible_para']==='premium' ? 'bg-warning text-dark' : 'bg-primary') ?>">
                                                <?= ucfirst($pub['visible_para']) ?>
                                            </span>
                                        </td>
                                        <td><small><?= date('d/m/Y', strtotime($pub['fecha_publicacion'])) ?></small></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="editar_publicacion.php?id=<?= $pub['id'] ?>" 
                                                   class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="eliminar_publicacion.php?id=<?= $pub['id'] ?>" 
                                                   class="btn btn-outline-danger btn-sm btn-eliminar" data-bs-toggle="tooltip" title="Eliminar">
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
            </div>

            <!-- Suscripciones recientes -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">
                            <i class="fas fa-crown me-2 text-warning"></i>Suscripciones recientes
                        </h6>
                        <a href="suscripciones.php" class="btn btn-outline-warning btn-sm">Ver todas</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Plan</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (mysqli_num_rows($subs_recientes) === 0): ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Sin suscripciones aún</td></tr>
                                <?php else:
                                    while ($sub = mysqli_fetch_assoc($subs_recientes)): ?>
                                    <tr>
                                        <td>
                                            <small class="fw-semibold"><?= htmlspecialchars($sub['nombre']) ?></small><br>
                                            <span class="text-muted" style="font-size:0.75rem"><?= htmlspecialchars($sub['correo']) ?></span>
                                        </td>
                                        <td><small><?= htmlspecialchars($sub['plan']) ?></small></td>
                                        <td>
                                            <span class="badge <?= $sub['estado']==='completado'?'bg-success':($sub['estado']==='cancelado'?'bg-danger':'bg-warning text-dark') ?>">
                                                <?= ucfirst($sub['estado']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
