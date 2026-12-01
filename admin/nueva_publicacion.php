<?php
// admin/nueva_publicacion.php — Crear nueva publicación

session_start();
include '../php/conexion.php';
include '../php/auth.php';
define('BASE_URL', '../');
requireAdmin();

$categorias = mysqli_query($conn, "SELECT * FROM categorias ORDER BY nombre");

$error   = '';
$exito   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $cat_id    = (int)($_POST['categoria_id'] ?? 0);
    $fecha     = $_POST['fecha_publicacion'] ?? date('Y-m-d');
    $acceso    = $_POST['visible_para'] ?? 'todos';
    $autor_id  = (int)$_SESSION['usuario_id'];

    if (empty($titulo) || empty($contenido) || $cat_id < 1) {
        $error = 'Por favor completa todos los campos requeridos.';
    } else {
        $cat_q = mysqli_query($conn, "SELECT nombre FROM categorias WHERE id = '$cat_id' LIMIT 1");
        $categoria = ($cat_q && mysqli_num_rows($cat_q) > 0) ? mysqli_fetch_assoc($cat_q)['nombre'] : '';
        if ($categoria === '') {
            $error = 'La categoría seleccionada no existe.';
        }

        // Manejar imagen
        $imagen = null;
        if (empty($error) && !empty($_FILES['imagen']['name'])) {
            $ext_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $ext_permitidas)) {
                $error = 'Solo se permiten imágenes JPG, PNG, GIF o WEBP.';
            } elseif ($_FILES['imagen']['size'] > 5 * 1024 * 1024) {
                $error = 'La imagen no puede pesar más de 5 MB.';
            } else {
                $nombre_img = uniqid('img_') . '.' . $ext;
                move_uploaded_file($_FILES['imagen']['tmp_name'], '../uploads/' . $nombre_img);
                $imagen = $nombre_img;
            }
        }

        if (empty($error)) {
            $titulo_safe    = mysqli_real_escape_string($conn, $titulo);
            $contenido_safe = mysqli_real_escape_string($conn, $contenido);
            $categoria_safe = mysqli_real_escape_string($conn, $categoria);
            $acceso_safe    = in_array($acceso, ['todos','basica','premium']) ? $acceso : 'todos';
            $imagen_val     = $imagen ? "'$imagen'" : "NULL";

            $q = "INSERT INTO blog (titulo, `desc`, img, tags, estado, id_autor, fecha_publicacion, visible_para)
                  VALUES ('$titulo_safe', '$contenido_safe', $imagen_val, '$categoria_safe', 'publicada', '$autor_id', '$fecha', '$acceso_safe')";

            if (mysqli_query($conn, $q)) {
                header('location: publicaciones.php?exito=pub_creada');
                exit;
            } else {
                $error = 'Error al guardar: ' . mysqli_error($conn);
            }
        }
    }
}

$active_page = 'nueva_publicacion';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Publicación — TechBlog MX</title>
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
                <h2 class="fw-bold mb-0">Nueva Publicación</h2>
                <small class="text-muted">Crear y publicar artículo</small>
            </div>
            <a href="publicaciones.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                    <!-- Título -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-heading me-2 text-info"></i>Título</h6>
                            <input type="text" name="titulo" class="form-control form-control-lg"
                                   placeholder="Escribe el título del artículo…"
                                   value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>" required>
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-align-left me-2 text-info"></i>Contenido</h6>
                            <textarea name="contenido" class="form-control" rows="14"
                                      placeholder="Escribe el contenido del artículo aquí…" required><?= htmlspecialchars($_POST['contenido'] ?? '') ?></textarea>
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Puedes usar saltos de línea para párrafos.
                            </small>
                        </div>
                    </div>

                    <!-- Imagen -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-image me-2 text-info"></i>Imagen destacada</h6>
                            <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*">
                            <small class="text-muted">JPG, PNG, GIF o WEBP. Máx. 5 MB.</small>
                            <img id="img-preview" src="#" alt="Preview" class="img-fluid rounded mt-3 d-none" style="max-height:200px;">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-info btn-lg w-100">
                        <i class="fas fa-paper-plane me-2"></i>Publicar artículo
                    </button>
            </div>

            <!-- Opciones laterales -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-cog me-2 text-info"></i>Opciones de publicación
                    </div>
                    <div class="card-body">
                        <!-- Categoría -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-tag me-1"></i>Categoría *
                            </label>
                            <select name="categoria_id" class="form-select" required>
                                <option value="">— Selecciona —</option>
                                <?php while ($cat = mysqli_fetch_assoc($categorias)): ?>
                                    <option value="<?= $cat['id'] ?>" 
                                        <?= (($_POST['categoria_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Fecha -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-calendar me-1"></i>Fecha de publicación *
                            </label>
                            <input type="date" name="fecha_publicacion" class="form-control"
                                   value="<?= $_POST['fecha_publicacion'] ?? date('Y-m-d') ?>" required>
                        </div>

                        <!-- Acceso -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-lock me-1"></i>Visible para
                            </label>
                            <select name="visible_para" class="form-select">
                                <option value="todos" <?= (($_POST['visible_para'] ?? 'todos')==='todos')?'selected':'' ?>>
                                    🌐 Todos (público)
                                </option>
                                <option value="basica" <?= (($_POST['visible_para'] ?? '')==='basica')?'selected':'' ?>>
                                    ⭐ Membresía Básica+
                                </option>
                                <option value="premium" <?= (($_POST['visible_para'] ?? '')==='premium')?'selected':'' ?>>
                                    💎 Solo Premium
                                </option>
                            </select>
                            <small class="text-muted">Controla quién puede leer este artículo.</small>
                        </div>
                    </div>
                </div>

                <!-- Ayuda -->
                <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                    <div class="card-body">
                        <h6 class="fw-bold"><i class="fas fa-lightbulb me-2 text-info"></i>Consejos</h6>
                        <ul class="small mb-0 ps-3">
                            <li>Usa títulos descriptivos y atractivos.</li>
                            <li>Artículos de al menos 300 palabras obtienen mejor engagement.</li>
                            <li>Las imágenes de 1200×630 px se ven mejor.</li>
                            <li>Artículos "Premium" solo los ven miembros premium.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
