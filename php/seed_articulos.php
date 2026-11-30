<?php
include 'conexion.php';

// Obtener IDs
$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM usuarios WHERE rol='admin' LIMIT 1"));
$cats = [];
$r = mysqli_query($conn, 'SELECT id, nombre FROM categorias');
while($c = mysqli_fetch_assoc($r)) $cats[$c['nombre']] = $c['id'];

$articulos = [
    ['Qué es la Inteligencia Artificial Generativa y cómo está cambiando todo',
     'La IA generativa es una rama de la inteligencia artificial que permite a las máquinas crear contenido original: texto, imágenes, código, música y más. Modelos como GPT-4, DALL-E y Gemini han revolucionado la forma en que interactuamos con la tecnología.

Desde su adopción masiva en 2023, herramientas como ChatGPT superaron los 100 millones de usuarios en tiempo récord, estableciendo un nuevo estándar en la velocidad de adopción tecnológica.

¿Cómo funciona? Estos modelos son entrenados con enormes cantidades de datos y aprenden patrones estadísticos del lenguaje humano. Al generar texto, predicen la próxima palabra más probable dado el contexto.

El impacto es profundo en sectores como educación, medicina, programación y creatividad. Sin embargo, también plantea desafíos éticos importantes sobre la autoría, derechos de autor y el futuro del trabajo.',
     'Inteligencia Artificial', '2026-11-01', 'todos'],

    ['Los 10 frameworks de JavaScript más populares en 2026',
     'El ecosistema de JavaScript continúa evolucionando a un ritmo acelerado. Aquí los frameworks más demandados este año.

1. React - Sigue siendo el rey con un 42% de adopción
2. Vue.js - Favorito por su curva de aprendizaje suave
3. Angular - Domina en proyectos empresariales grandes
4. Next.js - El estándar para React con SSR
5. Svelte - Ganando terreno por su rendimiento excepcional

Cada uno tiene sus casos de uso ideales. La elección depende del proyecto, el equipo y los requerimientos de rendimiento.',
     'Desarrollo Web', '2026-11-03', 'todos'],

    ['Ciberseguridad en 2026: Las amenazas que debes conocer',
     'El panorama de amenazas cibernéticas ha evolucionado dramáticamente. Los ataques de ransomware han alcanzado nuevos máximos mientras que la IA está siendo usada tanto por defensores como atacantes.

Principales amenazas: Ransomware como servicio, ataques impulsados por IA, vulnerabilidades en IoT, phishing avanzado con deepfakes.

Protección básica: Autenticación de dos factores, gestor de contraseñas, VPN confiable, actualizaciones al día, backups regulares.',
     'Ciberseguridad', '2026-11-05', 'basica'],

    ['Review: Las mejores laptops para programadores en 2026',
     'Si eres desarrollador, tu laptop es tu herramienta más importante. Después de probar más de 15 modelos, aquí están nuestras recomendaciones.

Tier Premium: MacBook Pro M4 Pro es la reina absoluta de rendimiento y batería. Dell XPS 15 2026 tiene una pantalla OLED espectacular.

Tier Mid-Range: ASUS ZenBook Pro ofrece excelente relación calidad-precio. Lenovo ThinkPad X1 Carbon es la favorita de los profesionales.

Nuestra recomendación: MacBook Air M3, el balance perfecto entre rendimiento, portabilidad y precio.',
     'Hardware', '2026-11-07', 'basica'],

    ['Docker y Kubernetes: La guía definitiva para principiantes',
     'La containerización ha revolucionado el despliegue de aplicaciones. Docker y Kubernetes son hoy habilidades fundamentales para cualquier desarrollador.

Docker permite empaquetar una aplicación con todas sus dependencias en un contenedor portable. Comandos esenciales: docker build, docker run, docker-compose up.

Kubernetes es un orquestador que automatiza despliegue, scaling y gestión de contenedores. Conceptos clave: Pods, Deployments, Services, Ingress.

Comenzar con Minikube localmente es el primer paso recomendado.',
     'Software', '2026-11-08', 'premium'],

    ['Los gadgets tech más innovadores del año',
     'El mercado de gadgets no para de sorprendernos. Los dispositivos más innovadores de este año:

1. Gafas AR de nueva generación - La realidad aumentada finalmente lista para el consumidor masivo
2. Auriculares con traducción en tiempo real - Elimina las barreras del idioma
3. Smartwatches médicos - Monitoreo de glucosa y ECG desde la muñeca
4. Proyectores portátiles 4K - Cine en cualquier lugar

El gadget del año: Las gafas de realidad mixta que combinan trabajo y entretenimiento de manera seamless.',
     'Gadgets', '2026-11-10', 'todos'],
];

echo "<pre>";
foreach($articulos as $art) {
    $cat_id  = $cats[$art[2]] ?? 1;
    $autor_id = $admin['id'];
    $t = mysqli_real_escape_string($conn, $art[0]);
    $c = mysqli_real_escape_string($conn, $art[1]);
    $f = $art[3];
    $v = $art[4];
    
    $q = "INSERT INTO publicaciones (titulo, contenido, categoria_id, autor_id, fecha_publicacion, visible_para)
          VALUES ('$t', '$c', '$cat_id', '$autor_id', '$f', '$v')";
    
    if (mysqli_query($conn, $q)) {
        echo "✅ Artículo creado: " . $art[0] . "\n";
    } else {
        echo "❌ Error: " . mysqli_error($conn) . "\n";
    }
}
echo "\n🎉 Artículos de demo insertados!";
echo "\n<a href='../index.php'>← Ir al blog</a>";
echo "</pre>";
?>
