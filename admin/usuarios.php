<?php
// admin/usuarios.php — Gestión de usuarios
session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

$usuarios = mysqli_query($conn, "SELECT u.id_usr AS id, u.nom_usr AS nombre, u.mail AS correo,
        u.tip_usu,
        COALESCE((SELECT pl.nivel FROM suscripciones s
                  JOIN planes pl ON pl.id = s.plan_id
                  WHERE s.usuario_id = u.id_usr AND s.estado = 'completado'
                  ORDER BY s.fecha_inicio DESC LIMIT 1), 'ninguna') AS suscripcion
    FROM usuario u ORDER BY u.id_usr DESC");
$active_page = 'usuarios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios — TechBlog MX Admin</title>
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
                <h2 class="fw-bold mb-0">Usuarios</h2>
                <small class="text-muted">Gestiona los usuarios del blog</small>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-users me-2 text-info"></i>
                <?= mysqli_num_rows($usuarios) ?> usuarios registrados
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Suscripción</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $n=1; while ($u = mysqli_fetch_assoc($usuarios)): ?>
                            <tr>
                                <td class="text-muted small"><?= $n++ ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($u['nombre']) ?></td>
                                <td><small><?= htmlspecialchars($u['correo']) ?></small></td>
                                <td>
                                    <span class="badge <?= (int)$u['tip_usu'] === 1 ? 'bg-danger' : 'bg-secondary' ?>">
                                        <?= (int)$u['tip_usu'] === 1 ? 'Administrador' : 'Usuario' ?>
                                    </span>
                                </td>
                                <td>
                                    <?php $sb = $u['suscripcion'];
                                    $sbColor = $sb==='premium'?'warning':($sb==='basica'?'info':'secondary'); ?>
                                    <span class="badge bg-<?= $sbColor ?> <?= $sbColor==='warning'?'text-dark':'' ?>">
                                        <?= $sb==='ninguna'?'Sin membresía':ucfirst($sb) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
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
