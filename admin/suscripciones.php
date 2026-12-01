<?php

// admin/suscripciones.php — Gestión de suscripciones + PDF
session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

$subs = mysqli_query($conn, "SELECT s.*, u.nom_usr AS nombre, u.mail AS correo, p.nombre AS plan, p.nivel
    FROM suscripciones s
    JOIN usuario u ON u.id_usr = s.usuario_id
    JOIN planes p ON p.id = s.plan_id
    ORDER BY s.fecha_inicio DESC");

// Totales por plan
$stats = mysqli_query($conn, "SELECT p.nombre, COUNT(s.id) AS total, SUM(s.monto) AS ingresos
    FROM suscripciones s JOIN planes p ON p.id = s.plan_id
    WHERE s.estado = 'completado'
    GROUP BY p.id");

$active_page = 'suscripciones';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suscripciones — TechBlog MX Admin</title>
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
                <h2 class="fw-bold mb-0">Suscripciones</h2>
                <small class="text-muted">Historial de pagos y membresías</small>
            </div>
            <a href="../php/reporte_pdf.php" target="_blank" class="btn btn-danger">
                <i class="fas fa-file-pdf me-2"></i>Descargar Reporte PDF
            </a>
        </div>

        <!-- Stats por plan -->
        <div class="row g-3 mb-4">
            <?php while ($st = mysqli_fetch_assoc($stats)): ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex gap-3 align-items-center">
                        <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                            <i class="fas fa-crown fa-xl text-warning"></i>
                        </div>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($st['nombre']) ?></div>
                            <div><?= $st['total'] ?> suscripciones · $<?= number_format($st['ingresos'], 2) ?> MXN</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-crown me-2 text-warning"></i>Todas las suscripciones
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Usuario</th>
                                <th>Plan</th>
                                <th>Monto</th>
                                <th>Estado</th>
                                <th>Fecha inicio</th>
                                <th>Vence</th>
                                <th>Orden PayPal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $n=1; while ($s = mysqli_fetch_assoc($subs)): ?>
                            <tr>
                                <td class="text-muted small"><?= $n++ ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($s['nombre']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($s['correo']) ?></small>
                                </td>
                                <td>
                                    <span class="badge <?= $s['nivel']==='premium'?'bg-warning text-dark':'bg-info' ?>">
                                        <?= htmlspecialchars($s['plan']) ?>
                                    </span>
                                </td>
                                <td><strong>$<?= number_format($s['monto'], 2) ?> MXN</strong></td>
                                <td>
                                    <span class="badge <?= $s['estado']==='completado'?'bg-success':($s['estado']==='cancelado'?'bg-danger':'bg-warning text-dark') ?>">
                                        <?= ucfirst($s['estado']) ?>
                                    </span>
                                </td>
                                <td><small><?= date('d/m/Y H:i', strtotime($s['fecha_inicio'])) ?></small></td>
                                <td><small><?= $s['fecha_fin'] ? date('d/m/Y', strtotime($s['fecha_fin'])) : '—' ?></small></td>
                                <td><code style="font-size:0.7rem"><?= htmlspecialchars(substr($s['orden_paypal'] ?? '—', 0, 15)) ?><?= strlen($s['orden_paypal'] ?? '') > 15 ? '…' : '' ?></code></td>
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
