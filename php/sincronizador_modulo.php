<?php
// sincronizador_modulo.php - Sincronizacion automatica entre la web y la app movil

function sincronizar_con_app_movil($conexion) {
    if (!$conexion) return;

    // 1. Usuarios de blog_web hacia bd_aplicacion_movil
    $res_u = $conexion->query("SELECT id_usuario, nombre, correo, password, rol FROM blog_web.usuarios");
    if ($res_u) {
        while ($u = $res_u->fetch_assoc()) {
            $tipo = ($u['rol'] === 'administrador') ? 1 : 2;
            $stmt = $conexion->prepare("INSERT INTO bd_aplicacion_movil.usuario (id_usr, nom_usr, mail, pass, tip_usu) 
                VALUES (?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE nom_usr = VALUES(nom_usr), pass = VALUES(pass), tip_usu = VALUES(tip_usu)");
            if ($stmt) {
                $stmt->bind_param("isssi", $u['id_usuario'], $u['nombre'], $u['correo'], $u['password'], $tipo);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    // 2. Usuarios de blog_tecnologia_db hacia bd_aplicacion_movil
    $res_u2 = $conexion->query("SELECT id, nombre, correo, contrasena, rol FROM blog_tecnologia_db.usuarios");
    if ($res_u2) {
        while ($u2 = $res_u2->fetch_assoc()) {
            $tipo = ($u2['rol'] === 'admin') ? 1 : 2;
            $stmt2 = $conexion->prepare("INSERT INTO bd_aplicacion_movil.usuario (nom_usr, mail, pass, tip_usu) 
                VALUES (?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE nom_usr = VALUES(nom_usr), pass = VALUES(pass), tip_usu = VALUES(tip_usu)");
            if ($stmt2) {
                $stmt2->bind_param("sssi", $u2['nombre'], $u2['correo'], $u2['contrasena'], $tipo);
                $stmt2->execute();
                $stmt2->close();
            }
        }
    }

    // 3. Publicaciones de blog_web hacia bd_aplicacion_movil.blog
    $res_p = $conexion->query("SELECT id_publicacion, titulo, contenido, imagen, categoria FROM blog_web.publicaciones");
    if ($res_p) {
        while ($p = $res_p->fetch_assoc()) {
            $stmt3 = $conexion->prepare("INSERT INTO bd_aplicacion_movil.blog (id_blog, titulo, `desc`, img, tags) 
                VALUES (?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE titulo = VALUES(titulo), `desc` = VALUES(`desc`), img = VALUES(img), tags = VALUES(tags)");
            if ($stmt3) {
                $stmt3->bind_param("issss", $p['id_publicacion'], $p['titulo'], $p['contenido'], $p['imagen'], $p['categoria']);
                $stmt3->execute();
                $stmt3->close();
            }
        }
    }

    // 4. Blogs de bd_aplicacion_movil hacia blog_web.publicaciones
    $res_p2 = $conexion->query("SELECT id_blog, titulo, `desc`, img, tags FROM bd_aplicacion_movil.blog");
    if ($res_p2) {
        while ($p2 = $res_p2->fetch_assoc()) {
            $cat = !empty($p2['tags']) ? $p2['tags'] : 'General';
            $stmt4 = $conexion->prepare("INSERT IGNORE INTO blog_web.publicaciones (id_publicacion, titulo, contenido, imagen, categoria, estado, id_autor) 
                VALUES (?, ?, ?, ?, ?, 'publicada', 1)");
            if ($stmt4) {
                $stmt4->bind_param("issss", $p2['id_blog'], $p2['titulo'], $p2['desc'], $p2['img'], $cat);
                $stmt4->execute();
                $stmt4->close();
            }
        }
    }

    // 5. Comentarios de blog_web hacia bd_aplicacion_movil.comentarios
    $res_c = $conexion->query("SELECT id_comentario, comentario, id_usuario, id_publicacion, fecha_comentario FROM blog_web.comentarios");
    if ($res_c) {
        while ($c = $res_c->fetch_assoc()) {
            $f = !empty($c['fecha_comentario']) ? $c['fecha_comentario'] : date('Y-m-d H:i:s');
            $stmt5 = $conexion->prepare("INSERT IGNORE INTO bd_aplicacion_movil.comentarios (id_comentario, comentario, usr_id, blog_id, fecha, estatus) 
                VALUES (?, ?, ?, ?, ?, 1)");
            if ($stmt5) {
                $stmt5->bind_param("isiis", $c['id_comentario'], $c['comentario'], $c['id_usuario'], $c['id_publicacion'], $f);
                $stmt5->execute();
                $stmt5->close();
            }
        }
    }

    // 6. Comentarios de bd_aplicacion_movil hacia blog_web.comentarios
    $res_c2 = $conexion->query("SELECT id_comentario, comentario, usr_id, blog_id, fecha FROM bd_aplicacion_movil.comentarios");
    if ($res_c2) {
        while ($c2 = $res_c2->fetch_assoc()) {
            $stmt6 = $conexion->prepare("INSERT IGNORE INTO blog_web.comentarios (id_comentario, comentario, id_usuario, id_publicacion, fecha_comentario) 
                VALUES (?, ?, ?, ?, ?)");
            if ($stmt6) {
                $stmt6->bind_param("isiis", $c2['id_comentario'], $c2['comentario'], $c2['usr_id'], $c2['blog_id'], $c2['fecha']);
                $stmt6->execute();
                $stmt6->close();
            }
        }
    }
}
?>
