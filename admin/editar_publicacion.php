<?php
// admin/editar_publicacion.php — Editar publicación existente
session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id < 1) { header('location: publicaciones.php'); exit; }

$pub_q = mysqli_query($conn, "SELECT b.id_blog AS id, b.titulo, b.`desc` AS contenido, b.img AS imagen,
        COALESCE(NULLIF(b.tags, ''), 'General') AS categoria, b.visible_para, b.fecha_publicacion
    FROM blog b WHERE b.id_blog = '$id' LIMIT 1");
if (!$pub_q || mysqli_num_rows($pub_q) === 0) { header('location: publicaciones.php'); exit; }
$pub = mysqli_fetch_assoc($pub_q);

$categorias = mysqli_query($conn, "SELECT * FROM categorias ORDER BY nombre");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $cat_id    = (int)($_POST['categoria_id'] ?? 0);
    $fecha     = $_POST['fecha_publicacion'] ?? $pub['fecha_publicacion'];
    $acceso    = $_POST['visible_para'] ?? 'todos';

    if (empty($titulo) || empty($contenido) || $cat_id < 1) {
        $error = 'Por favor completa todos los campos requeridos.';
    } else {
        $cat_q = mysqli_query($conn, "SELECT nombre FROM categorias WHERE id = '$cat_id' LIMIT 1");
        $categoria = ($cat_q && mysqli_num_rows($cat_q) > 0) ? mysqli_fetch_assoc($cat_q)['nombre'] : '';
        if ($categoria === '') {
            $error = 'La categoría seleccionada no existe.';
        }

        $imagen = $pub['imagen'];

        if (empty($error) && !empty($_FILES['imagen']['name'])) {
            $ext_ok = ['jpg','jpeg','png','gif','webp'];
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $ext_ok)) {
                $error = 'Solo se permiten imágenes JPG, PNG, GIF o WEBP.';
            } else {
                // Eliminar imagen anterior solo si está en la carpeta de la web
                if ($pub['imagen'] && !str_starts_with($pub['imagen'], '/uploads/')
                    && file_exists('../uploads/' . $pub['imagen'])) {
                    unlink('../uploads/' . $pub['imagen']);
                }
                $nombre_img = uniqid('img_') . '.' . $ext;
                move_uploaded_file($_FILES['imagen']['tmp_name'], '../uploads/' . $nombre_img);
                $imagen = $nombre_img;
            }
        }

        if (empty($error)) {
            $t = mysqli_real_escape_string($conn, $titulo);
            $c = mysqli_real_escape_string($conn, $contenido);
            $cat_safe = mysqli_real_escape_string($conn, $categoria);
            $a = in_array($acceso, ['todos','basica','premium']) ? $acceso : 'todos';
            $img_val = $imagen ? "'$imagen'" : "NULL";

            mysqli_query($conn, "UPDATE blog SET
                titulo='$t', `desc`='$c', img=$img_val,
                tags='$cat_safe', fecha_publicacion='$fecha', visible_para='$a'
                WHERE id_blog='$id'");

            header('location: publicaciones.php?exito=pub_editada');
            exit;
        }
    }
}

$active_page = 'publicaciones';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Publicación — TechBlog MX</title>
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
                <h2 class="fw-bold mb-0">Editar Publicación</h2>
                <small class="text-muted">ID: #<?= $id ?></small>
            </div>
            <a href="publicaciones.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-heading me-2 text-info"></i>Título</h6>
                            <input type="text" name="titulo" class="form-control form-control-lg"
                                   value="<?= htmlspecialchars($_POST['titulo'] ?? $pub['titulo']) ?>" required>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-align-left me-2 text-info"></i>Contenido</h6>
                            <textarea name="contenido" class="form-control" rows="12" required><?= htmlspecialchars($_POST['contenido'] ?? $pub['contenido']) ?></textarea>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-image me-2 text-info"></i>Imagen</h6>
                            <?php if (!empty($pub['imagen'])): ?>
                                <div class="mb-3">
                                    <img src="<?= htmlspecialchars(urlImagen($pub['imagen'], '../uploads/')) ?>"
                                         alt="Imagen actual" class="img-thumbnail" style="max-height:150px;"
                                         onerror="this.style.display='none'">
                                    <small class="text-muted d-block mt-1">Imagen actual</small>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*">
                            <small class="text-muted">Deja vacío para conservar la imagen actual.</small>
                            <img id="img-preview" src="#" class="img-fluid rounded mt-3 d-none" style="max-height:200px;">
                        </div>
                    </div>
            </div><!-- col-lg-8 -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-cog me-2 text-info"></i>Opciones
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Categoría *</label>
                            <select name="categoria_id" class="form-select" required>
                                <?php
                                mysqli_data_seek($categorias, 0);
                                while ($cat = mysqli_fetch_assoc($categorias)):
                                    $sel = ((int)($_POST['categoria_id'] ?? 0) === (int)$cat['id'])
                                        || (empty($_POST['categoria_id']) && $cat['nombre'] === $pub['categoria'])
                                        ? 'selected' : '';
                                ?>
                                    <option value="<?= $cat['id'] ?>" <?= $sel ?>><?= htmlspecialchars($cat['nombre']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fecha de publicación *</label>
                            <input type="date" name="fecha_publicacion" class="form-control"
                                   value="<?= $_POST['fecha_publicacion'] ?? date('Y-m-d', strtotime($pub['fecha_publicacion'])) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Visible para</label>
                            <select name="visible_para" class="form-select">
                                <?php $vp = $_POST['visible_para'] ?? $pub['visible_para']; ?>
                                <option value="todos"   <?= $vp==='todos'  ?'selected':'' ?>>🌐 Todos</option>
                                <option value="basica"  <?= $vp==='basica' ?'selected':'' ?>>⭐ Básica+</option>
                                <option value="premium" <?= $vp==='premium'?'selected':'' ?>>💎 Premium</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-save me-2"></i>Guardar cambios
                        </button>
                    </div>
                </div>
            </div>
        </div><!-- row -->
        </form>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
