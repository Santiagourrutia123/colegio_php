<?php
require_once __DIR__ . '/../includes/config.php';
requerir_login();

// ── Acciones POST (crear / actualizar / eliminar) ────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar') {
        $id        = (int)($_POST['id'] ?? 0);
        $titulo    = trim($_POST['titulo'] ?? '');
        $cuerpo    = trim($_POST['cuerpo'] ?? '');
        $fecha     = $_POST['fecha_publicacion'] ?? date('Y-m-d');
        $publicado = isset($_POST['publicado']) ? 1 : 0;

        if (!$titulo || !$cuerpo) {
            flash('error', 'El título y el cuerpo son obligatorios.');
            redirect(BASE_URL . '/admin/noticia_form.php' . ($id ? "?id=$id" : ''));
        }

        // Subida de imagen
        $imagen = $_POST['imagen_actual'] ?? null;
        if (!empty($_FILES['imagen']['name'])) {
            $nuevo = subir_imagen($_FILES['imagen'], 'noticias');
            if ($nuevo === false) {
                flash('error', 'Error al subir la imagen. Verifica el tipo y tamaño (máx 5MB, JPG/PNG/WEBP).');
                redirect(BASE_URL . '/admin/noticia_form.php' . ($id ? "?id=$id" : ''));
            }
            // Eliminar imagen anterior
            if ($imagen && file_exists(UPLOAD_DIR . 'noticias/' . $imagen)) {
                unlink(UPLOAD_DIR . 'noticias/' . $imagen);
            }
            $imagen = $nuevo;
        }

        if ($id) {
            db()->prepare(
                'UPDATE noticias SET titulo=?, cuerpo=?, imagen=?, fecha_publicacion=?, publicado=? WHERE id=?'
            )->execute([$titulo, $cuerpo, $imagen, $fecha, $publicado, $id]);
            flash('success', 'Noticia actualizada correctamente.');
        } else {
            db()->prepare(
                'INSERT INTO noticias (titulo, cuerpo, imagen, fecha_publicacion, publicado, autor_id)
                 VALUES (?,?,?,?,?,?)'
            )->execute([$titulo, $cuerpo, $imagen, $fecha, $publicado, $_SESSION['usuario_id']]);
            flash('success', 'Noticia publicada correctamente.');
        }
        redirect(BASE_URL . '/admin/noticias.php');
    }

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        $n  = db()->prepare('SELECT imagen FROM noticias WHERE id=?');
        $n->execute([$id]);
        $fila = $n->fetch();
        if ($fila && $fila['imagen'] && file_exists(UPLOAD_DIR . 'noticias/' . $fila['imagen'])) {
            unlink(UPLOAD_DIR . 'noticias/' . $fila['imagen']);
        }
        db()->prepare('DELETE FROM noticias WHERE id=?')->execute([$id]);
        flash('success', 'Noticia eliminada.');
        redirect(BASE_URL . '/admin/noticias.php');
    }
}

// ── Detectar si es lista o formulario ───────────────────────
$vista = isset($_GET['id']) || isset($_GET['nueva']) ? 'form' : 'lista';
$noticia = null;

if ($vista === 'form' && isset($_GET['id'])) {
    $stmt = db()->prepare('SELECT * FROM noticias WHERE id=?');
    $stmt->execute([(int)$_GET['id']]);
    $noticia = $stmt->fetch();
    if (!$noticia) { flash('error', 'Noticia no encontrada.'); redirect(BASE_URL . '/admin/noticias.php'); }
}

$page_titulo = $vista === 'form' ? ($noticia ? 'Editar noticia' : 'Nueva noticia') : 'Gestión de noticias';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_titulo) ?> | <?= SITIO_NOMBRE ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
</head>
<body class="admin-body">

<?php
// ── Sidebar simplificado (include parcial) ───────────────────
$mensajes_nuevos = db()->query("SELECT COUNT(*) FROM mensajes_contacto WHERE leido=0")->fetchColumn();
include __DIR__ . '/partials/sidebar.php';
?>

<main class="admin-main">
  <div class="admin-topbar">
    <h1><?= e($page_titulo) ?></h1>
    <div style="display:flex;gap:0.75rem;">
      <?php if ($vista === 'form'): ?>
        <a href="noticias.php" class="btn btn-outline btn-sm">← Volver a la lista</a>
      <?php else: ?>
        <a href="noticia_form.php?nueva=1" class="btn btn-primario btn-sm">+ Nueva noticia</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="admin-content">

    <?php if ($flash): ?>
    <div class="alerta alerta-<?= e($flash['tipo']) ?>" data-auto-close role="alert">
      <?= e($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <?php if ($vista === 'lista'): ?>
    <!-- ══ LISTA ════════════════════════════════════════════ -->
    <?php
    $pagina = max(1, (int)($_GET['p'] ?? 1));
    $por_pagina = 10;
    $offset = ($pagina - 1) * $por_pagina;
    $total  = db()->query("SELECT COUNT(*) FROM noticias")->fetchColumn();
    $noticias = db()->prepare(
      "SELECT n.*, u.nombre AS autor_nombre
       FROM noticias n
       LEFT JOIN usuarios u ON n.autor_id = u.id
       ORDER BY n.created_at DESC
       LIMIT $por_pagina OFFSET $offset"
    );
    $noticias->execute();
    $noticias = $noticias->fetchAll();
    $total_pags = ceil($total / $por_pagina);
    ?>
    <table class="tabla-admin">
      <thead>
        <tr>
          <th style="width:40%">Título</th>
          <th>Autor</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($noticias as $n): ?>
        <tr>
          <td>
            <strong style="font-size:0.9rem;"><?= e($n['titulo']) ?></strong>
          </td>
          <td style="font-size:0.82rem;color:var(--gris-texto);"><?= e($n['autor_nombre'] ?? '—') ?></td>
          <td style="font-size:0.82rem;white-space:nowrap;">
            <?= date('d/m/Y', strtotime($n['fecha_publicacion'])) ?>
          </td>
          <td>
            <span class="badge <?= $n['publicado'] ? 'badge-verde' : 'badge-gris' ?>">
              <?= $n['publicado'] ? 'Publicado' : 'Borrador' ?>
            </span>
          </td>
          <td>
            <div class="acciones">
              <a href="noticias.php?id=<?= $n['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
              <form method="POST" action="noticias.php" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id"     value="<?= $n['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm"
                        data-confirm="¿Eliminar esta noticia? Esta acción no se puede deshacer.">
                  Eliminar
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$noticias): ?>
        <tr><td colspan="5" class="text-center text-muted" style="padding:2rem;">No hay noticias.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php if ($total_pags > 1): ?>
    <div class="paginacion" style="margin-top:1.5rem;">
      <?php for ($i = 1; $i <= $total_pags; $i++): ?>
        <?php if ($i === $pagina): ?>
          <span class="actual"><?= $i ?></span>
        <?php else: ?>
          <a href="?p=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <!-- ══ FORMULARIO ═══════════════════════════════════════ -->
    <div class="form-card">
      <div class="form-card-header">
        <span style="font-size:1.2rem;">📰</span>
        <h2><?= $noticia ? 'Editar noticia' : 'Nueva noticia' ?></h2>
      </div>
      <div class="form-card-body">
        <form method="POST" action="noticias.php" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="accion" value="guardar">
          <input type="hidden" name="id" value="<?= (int)($noticia['id'] ?? 0) ?>">
          <input type="hidden" name="imagen_actual" value="<?= e($noticia['imagen'] ?? '') ?>">

          <div class="form-group">
            <label for="titulo">Título <span class="requerido">*</span></label>
            <input type="text" id="titulo" name="titulo" class="form-control"
                   value="<?= e($noticia['titulo'] ?? '') ?>" required maxlength="250"
                   placeholder="Título de la noticia o comunicado">
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label for="fecha_publicacion">Fecha de publicación</label>
              <input type="date" id="fecha_publicacion" name="fecha_publicacion"
                     class="form-control"
                     value="<?= e($noticia['fecha_publicacion'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:1.25rem;">
              <label class="form-check">
                <input type="checkbox" name="publicado" value="1"
                       <?= ($noticia['publicado'] ?? 1) ? 'checked' : '' ?>>
                Publicar inmediatamente
              </label>
            </div>
          </div>

          <div class="form-group">
            <label for="cuerpo">Contenido <span class="requerido">*</span></label>
            <textarea id="cuerpo" name="cuerpo" class="form-control" required
                      rows="10" placeholder="Escribe el contenido completo de la noticia..."><?= e($noticia['cuerpo'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label for="input-imagen">Imagen de portada</label>
            <input type="file" id="input-imagen" name="imagen"
                   class="form-control" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted" style="font-size:0.78rem;margin-top:4px;display:block;">
              JPG, PNG o WEBP · máximo 5 MB
            </small>
            <?php if (!empty($noticia['imagen'])): ?>
            <div style="margin-top:0.75rem;">
              <p style="font-size:0.78rem;color:var(--gris-texto);margin-bottom:4px;">Imagen actual:</p>
              <img src="<?= BASE_URL ?>/public/uploads/noticias/<?= e($noticia['imagen']) ?>"
                   style="max-width:280px;border-radius:var(--radio);border:1px solid var(--gris-borde);"
                   alt="Imagen actual">
            </div>
            <?php endif; ?>
            <img id="preview-imagen" alt="Vista previa">
          </div>

          <div style="display:flex;gap:1rem;margin-top:0.5rem;">
            <button type="submit" class="btn btn-primario">
              <?= $noticia ? 'Guardar cambios' : 'Publicar noticia' ?>
            </button>
            <a href="noticias.php" class="btn btn-outline">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>

  </div>
</main>

<script src="<?= BASE_URL ?>/public/js/main.js"></script>
<script src="<?= BASE_URL ?>/public/js/admin.js"></script>
</body>
</html>
