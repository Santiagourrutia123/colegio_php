<?php
require_once __DIR__ . '/../includes/config.php';
requerir_login();

$nav_actual = 'documentos';
$mensajes_nuevos = db()->query("SELECT COUNT(*) FROM mensajes_contacto WHERE leido=0")->fetchColumn();

// ── Acciones POST ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar') {
        $id         = (int)($_POST['id'] ?? 0);
        $titulo     = trim($_POST['titulo']      ?? '');
        $descripcion= trim($_POST['descripcion'] ?? '');
        $categoria  = $_POST['categoria'] ?? 'otro';

        if (!$titulo) { flash('error', 'El título es obligatorio.'); redirect(BASE_URL . '/admin/documentos.php?nuevo=1'); }

        if ($id) {
            // Edición: archivo opcional
            $archivo = $_POST['archivo_actual'] ?? '';
            if (!empty($_FILES['archivo']['name'])) {
                $nuevo = subir_pdf($_FILES['archivo']);
                if (!$nuevo) { flash('error', 'Error al subir el PDF. Máx 10 MB.'); redirect(BASE_URL . '/admin/documentos.php?id=' . $id); }
                if ($archivo && file_exists(UPLOAD_DIR . 'documentos/' . $archivo)) unlink(UPLOAD_DIR . 'documentos/' . $archivo);
                $archivo = $nuevo;
            }
            db()->prepare('UPDATE documentos SET titulo=?,descripcion=?,archivo=?,categoria=? WHERE id=?')
               ->execute([$titulo, $descripcion, $archivo, $categoria, $id]);
            flash('success', 'Documento actualizado.');
        } else {
            // Nuevo: archivo obligatorio
            if (empty($_FILES['archivo']['name'])) { flash('error', 'Debes seleccionar un archivo PDF.'); redirect(BASE_URL . '/admin/documentos.php?nuevo=1'); }
            $archivo = subir_pdf($_FILES['archivo']);
            if (!$archivo) { flash('error', 'Error al subir el PDF. Verifica tipo y tamaño.'); redirect(BASE_URL . '/admin/documentos.php?nuevo=1'); }
            db()->prepare('INSERT INTO documentos (titulo,descripcion,archivo,categoria,subido_por) VALUES (?,?,?,?,?)')
               ->execute([$titulo, $descripcion, $archivo, $categoria, $_SESSION['usuario_id']]);
            flash('success', 'Documento subido correctamente.');
        }
        redirect(BASE_URL . '/admin/documentos.php');
    }

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        $row = db()->prepare('SELECT archivo FROM documentos WHERE id=?');
        $row->execute([$id]);
        $doc = $row->fetch();
        if ($doc && file_exists(UPLOAD_DIR . 'documentos/' . $doc['archivo'])) {
            unlink(UPLOAD_DIR . 'documentos/' . $doc['archivo']);
        }
        db()->prepare('DELETE FROM documentos WHERE id=?')->execute([$id]);
        flash('success', 'Documento eliminado.');
        redirect(BASE_URL . '/admin/documentos.php');
    }
}

// ── Vista: lista o formulario ────────────────────────────────
$vista = isset($_GET['id']) || isset($_GET['nuevo']) ? 'form' : 'lista';
$doc = null;
if ($vista === 'form' && isset($_GET['id'])) {
    $s = db()->prepare('SELECT * FROM documentos WHERE id=?');
    $s->execute([(int)$_GET['id']]);
    $doc = $s->fetch();
    if (!$doc) { flash('error', 'Documento no encontrado.'); redirect(BASE_URL . '/admin/documentos.php'); }
}

$cats = ['circular'=>'Circular','convivencia'=>'Manual de Convivencia','horario'=>'Horario','otro'=>'Otro'];
$flash = get_flash();
$page_titulo = $vista === 'form' ? ($doc ? 'Editar documento' : 'Subir documento') : 'Documentos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= e($page_titulo) ?> | <?= SITIO_NOMBRE ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
</head>
<body class="admin-body">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-topbar">
    <h1><?= e($page_titulo) ?></h1>
    <div style="display:flex;gap:.75rem;">
      <?php if ($vista === 'form'): ?>
        <a href="documentos.php" class="btn btn-outline btn-sm">← Lista</a>
      <?php else: ?>
        <a href="documentos.php?nuevo=1" class="btn btn-primario btn-sm">⬆ Subir PDF</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="admin-content">

    <?php if ($flash): ?>
    <div class="alerta alerta-<?= e($flash['tipo']) ?>" data-auto-close><?= e($flash['msg']) ?></div>
    <?php endif; ?>

    <?php if ($vista === 'lista'): ?>
    <table class="tabla-admin">
      <thead><tr><th style="width:35%">Título</th><th>Categoría</th><th>Fecha</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php
        $docs = db()->query("SELECT d.*,u.nombre AS autor FROM documentos d LEFT JOIN usuarios u ON d.subido_por=u.id ORDER BY d.created_at DESC")->fetchAll();
        foreach ($docs as $d):
        ?>
        <tr>
          <td><strong style="font-size:.9rem;"><?= e($d['titulo']) ?></strong></td>
          <td><span class="badge badge-gris"><?= $cats[$d['categoria']] ?? e($d['categoria']) ?></span></td>
          <td style="font-size:.82rem;color:var(--gris-texto);"><?= date('d/m/Y', strtotime($d['created_at'])) ?></td>
          <td>
            <div class="acciones">
              <a href="<?= BASE_URL ?>/public/uploads/documentos/<?= e($d['archivo']) ?>"
                 class="btn btn-outline btn-sm" target="_blank">Ver PDF</a>
              <a href="documentos.php?id=<?= $d['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm"
                        data-confirm="¿Eliminar este documento permanentemente?">Eliminar</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$docs): ?>
        <tr><td colspan="4" class="text-center text-muted" style="padding:2rem;">Sin documentos.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php else: ?>
    <div class="form-card">
      <div class="form-card-header"><span>📄</span><h2><?= $doc ? 'Editar documento' : 'Subir nuevo documento' ?></h2></div>
      <div class="form-card-body">
        <form method="POST" action="documentos.php" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="accion" value="guardar">
          <input type="hidden" name="id" value="<?= (int)($doc['id'] ?? 0) ?>">
          <input type="hidden" name="archivo_actual" value="<?= e($doc['archivo'] ?? '') ?>">

          <div class="form-group">
            <label for="titulo">Título <span class="requerido">*</span></label>
            <input type="text" id="titulo" name="titulo" class="form-control"
                   value="<?= e($doc['titulo'] ?? '') ?>" required maxlength="200"
                   placeholder="Nombre del documento">
          </div>
          <div class="form-grid-2">
            <div class="form-group">
              <label for="categoria">Categoría</label>
              <select id="categoria" name="categoria" class="form-control">
                <?php foreach ($cats as $k => $v): ?>
                  <option value="<?= $k ?>" <?= ($doc['categoria'] ?? 'otro') === $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label for="descripcion">Descripción breve</label>
              <input type="text" id="descripcion" name="descripcion" class="form-control"
                     value="<?= e($doc['descripcion'] ?? '') ?>" maxlength="300"
                     placeholder="Descripción opcional">
            </div>
          </div>
          <div class="form-group">
            <label for="archivo">Archivo PDF <?= !$doc ? '<span class="requerido">*</span>' : '' ?></label>
            <input type="file" id="archivo" name="archivo" class="form-control"
                   accept="application/pdf" <?= !$doc ? 'required' : '' ?>>
            <small class="text-muted" style="font-size:.78rem;margin-top:4px;display:block;">
              Solo PDF · máximo 10 MB
              <?php if ($doc): ?> — Deja vacío para conservar el archivo actual<?php endif; ?>
            </small>
            <?php if ($doc): ?>
            <div style="margin-top:.75rem;">
              <a href="<?= BASE_URL ?>/public/uploads/documentos/<?= e($doc['archivo']) ?>"
                 target="_blank" class="btn btn-outline btn-sm">Ver archivo actual</a>
            </div>
            <?php endif; ?>
          </div>
          <div style="display:flex;gap:1rem;">
            <button type="submit" class="btn btn-primario"><?= $doc ? 'Guardar cambios' : 'Subir documento' ?></button>
            <a href="documentos.php" class="btn btn-outline">Cancelar</a>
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
