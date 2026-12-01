<!-- ==================== ADMIN SIDEBAR ==================== -->
<nav class="admin-sidebar d-flex flex-column" style="width:260px;min-width:260px;">
    <div class="text-center py-4 border-bottom border-secondary">
        <a href="../index.php" class="text-decoration-none">
            <div class="text-white fw-bold fs-5">
                <i class="fas fa-microchip me-2 text-info"></i>Tech<span class="text-info">Blog</span> MX
            </div>
        </a>
        <div class="text-muted small mt-1">Panel de Administración</div>
    </div>

    <!-- Usuario -->
    <div class="p-3 border-bottom border-secondary text-center">
        <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
             style="width:48px;height:48px;">
            <i class="fas fa-user-shield text-white"></i>
        </div>
        <div class="text-white fw-semibold small"><?= htmlspecialchars($_SESSION['nombre']) ?></div>
        <span class="badge bg-info mt-1">Administrador</span>
    </div>

    <!-- Menú -->
    <ul class="nav flex-column p-3 flex-grow-1">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= ($active_page ?? '') === 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="publicaciones.php" class="nav-link <?= ($active_page ?? '') === 'publicaciones' ? 'active' : '' ?>">
                <i class="fas fa-newspaper"></i> Publicaciones
            </a>
        </li>
        <li class="nav-item">
            <a href="comentarios.php" class="nav-link <?= ($active_page ?? '') === 'comentarios' ? 'active' : '' ?>">
                <i class="fas fa-comments"></i> Comentarios
            </a>
        </li>
        <li class="nav-item">
            <a href="nueva_publicacion.php" class="nav-link <?= ($active_page ?? '') === 'nueva_publicacion' ? 'active' : '' ?>">
                <i class="fas fa-plus-circle"></i> Nueva publicación
            </a>
        </li>
        <li class="nav-item">
            <a href="usuarios.php" class="nav-link <?= ($active_page ?? '') === 'usuarios' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Usuarios
            </a>
        </li>
        <li class="nav-item">
            <a href="suscripciones.php" class="nav-link <?= ($active_page ?? '') === 'suscripciones' ? 'active' : '' ?>">
                <i class="fas fa-crown"></i> Suscripciones
            </a>
        </li>
        <li class="nav-item mt-2">
            <hr class="border-secondary">
        </li>
        <li class="nav-item">
            <a href="../php/reporte_pdf.php" target="_blank" class="nav-link">
                <i class="fas fa-file-pdf text-danger"></i> Reporte PDF
            </a>
        </li>
        <li class="nav-item">
            <a href="../index.php" class="nav-link">
                <i class="fas fa-external-link-alt"></i> Ver blog
            </a>
        </li>
    </ul>

    <!-- Cerrar sesión -->
    <div class="p-3 border-top border-secondary">
        <a href="../index.php?page=cerrar_sesion" class="btn btn-outline-danger btn-sm w-100">
            <i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión
        </a>
    </div>
</nav>
