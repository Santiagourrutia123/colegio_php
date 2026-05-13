<?php
require_once __DIR__ . '/../includes/config.php';
requerir_login();

$nav_actual      = 'eventos';
$mensajes_nuevos = db()->query("SELECT COUNT(*) FROM mensajes_contacto WHERE leido=0")->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar') {
        $id          = (int)($_POST['id'] ?? 0);
        $titulo      = trim($_POST['titulo']      ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $fecha_ini   = $_POST['fecha_inicio'] ?? '';
        $fecha_fin   = $_POST['fecha_fin']    ?: null;
        $tipo        = $_POST['tipo'] ?? 'academico';

        if (!$titulo || !$fecha_ini) {
            flash('error', 'Título y fecha de inicio son obligatorios.');
            redirect(BASE_URL . '/admin/eventos.php' . ($id ? "?id=$id" : '?nuevo=1'));
        }

        if ($id) {
            db()->prepare('UPDATE eventos SET titulo=?,descripcion=?,fecha_inicio=?,fecha_fin=?,tipo=? WHERE id=?')
               ->execute([$titulo, $descripcion, $fecha_ini, $fecha_fin, $tipo, $id]);
            flash('success', 'Evento actualizado.');
        } else {
            db()->prepare('INSERT INTO eventos (titulo,descripcion,fecha_inicio,fecha_fin,tipo,creado_por) VALUES (?,?,?,?,?,?)')
               ->execute([$titulo, $descripcion, $fecha_ini, $fecha_fin, $tipo, $_SESSION['usuario_id']]);
            flash('success', 'Evento creado correctamente.');
        }
        redirect(BASE_URL . '/admin/eventos.php');
    }

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        db()->prepare('DELETE FROM eventos WHERE id=?')->execute([$id]);
        flash('success', 'Evento eliminado.');
        redirect(BASE_URL . '/admin/eventos.php');
    }
}

$vista = isset($_GET['id']) || isset($_GET['nuevo']) ? 'form' : 'lista';
$ev = null;
if ($vista === 'form' && isset($_GET['id'])) {
    $s = db()->prepare('SELECT * FROM eventos WHERE id=?');
    $s->execute([(int)$_GET['id']]);
    $ev = $s->fetch();
    if (!$ev) { flash('error', 'Evento no encontrado.'); redirect(BASE_URL . '/admin/eventos.php'); }
}

$tipos = ['academico'=>'Académico','cultural'=>'Cultural','vacaciones'=>'Vacaciones','otro'=>'Otro'];
$flash = get_flash();
$page_titulo = $vista === 'form' ? ($ev ? 'Editar evento' : 'Nuevo evento') : 'Calendario';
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
        <a href="eventos.php" class="btn btn-outline btn-sm">← Lista</a>
      <?php else: ?>
        <a href="eventos.php?nuevo=1" class="btn btn-primario btn-sm">+ Nuevo evento</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="admin-content">

    <?php if ($flash): ?>
    <div class="alerta alerta-<?= e($flash['tipo']) ?>" data-auto-close><?= e($flash['msg']) ?></div>
    <?php endif; ?>

    <?php if ($vista === 'lista'): ?>
    <?php
    $anio = (int)($_GET['anio'] ?? date('Y'));
    $eventos = db()->prepare("SELECT * FROM eventos WHERE YEAR(fecha_inicio)=? ORDER BY fecha_inicio ASC");
    $eventos->execute([$anio]);
    $eventos = $eventos->fetchAll();
    ?>
    <!-- Filtro año -->
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;">
      <form method="GET" style="display:flex;gap:.5rem;align-items:center;">
        <label style="font-size:.875rem;font-weight:600;color:var(--azul-oscuro);">Año:</label>
        <select name="anio" class="form-control" style="width:auto;padding:7px 12px;" onchange="this.form.submit()">
          <?php for ($y = date('Y')-1; $y <= date('Y')+2; $y++): ?>
            <option value="<?= $y ?>" <?= $y===$anio?'selected':'' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </form>
      <span style="font-size:.85rem;color:var(--gris-texto);"><?= count($eventos) ?> evento(s)</span>
    </div>

    <table class="tabla-admin">
      <thead><tr><th style="width:35%">Título</th><th>Fecha inicio</th><th>Fecha fin</th><th>Tipo</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach ($eventos as $e): ?>
        <tr>
          <td><strong style="font-size:.9rem;"><?= e($e['titulo']) ?></strong></td>
          <td style="font-size:.85rem;white-space:nowrap;"><?= fecha_es($e['fecha_inicio']) ?></td>
          <td style="font-size:.85rem;white-space:nowrap;"><?= $e['fecha_fin'] ? fecha_es($e['fecha_fin']) : '—' ?></td>
          <td><span class="badge badge-azul"><?= $tipos[$e['tipo']] ?? e($e['tipo']) ?></span></td>
          <td>
            <div class="acciones">
              <a href="eventos.php?id=<?= $e['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $e['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm"
                        data-confirm="¿Eliminar este evento?">Eliminar</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$eventos): ?>
        <tr><td colspan="5" class="text-center text-muted" style="padding:2rem;">Sin eventos en <?= $anio ?>.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php else: ?>
    <div class="form-card">
      <div class="form-card-header"><span>📅</span><h2><?= $ev ? 'Editar evento' : 'Nuevo evento' ?></h2></div>
      <div class="form-card-body">
        <form method="POST" action="eventos.php" novalidate>
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="accion" value="guardar">
          <input type="hidden" name="id" value="<?= (int)($ev['id'] ?? 0) ?>">

          <div class="form-group">
            <label for="titulo">Título del evento <span class="requerido">*</span></label>
            <input type="text" id="titulo" name="titulo" class="form-control"
                   value="<?= e($ev['titulo'] ?? '') ?>" required maxlength="200"
                   placeholder="Ej: Día de la Ciencia, Inicio de clases, Vacaciones">
          </div>
          <div class="form-grid-2">
            <div class="form-group">
              <label for="fecha_inicio">Fecha de inicio <span class="requerido">*</span></label>
              <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control"
                     value="<?= e($ev['fecha_inicio'] ?? date('Y-m-d')) ?>" required>
            </div>
            <div class="form-group">
              <label for="fecha_fin">Fecha de fin <small class="text-muted">(opcional)</small></label>
              <input type="date" id="fecha_fin" name="fecha_fin" class="form-control"
                     value="<?= e($ev['fecha_fin'] ?? '') ?>">
            </div>
          </div>
          <div class="form-group">
            <label for="tipo">Tipo de evento</label>
            <select id="tipo" name="tipo" class="form-control">
              <?php foreach ($tipos as $k => $v): ?>
                <option value="<?= $k ?>" <?= ($ev['tipo'] ?? 'academico') === $k ? 'selected' : '' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="descripcion">Descripción <small class="text-muted">(opcional)</small></label>
            <textarea id="descripcion" name="descripcion" class="form-control" rows="4"
                      placeholder="Detalles adicionales sobre el evento..."><?= e($ev['descripcion'] ?? '') ?></textarea>
          </div>
          <div style="display:flex;gap:1rem;">
            <button type="submit" class="btn btn-primario"><?= $ev ? 'Guardar cambios' : 'Crear evento' ?></button>
            <a href="eventos.php" class="btn btn-outline">Cancelar</a>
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
