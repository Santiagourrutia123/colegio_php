<?php
require_once __DIR__ . '/../includes/config.php';
requerir_login();

$nav_actual      = 'mensajes';
$mensajes_nuevos = db()->query("SELECT COUNT(*) FROM mensajes_contacto WHERE leido=0")->fetchColumn();

// Marcar como leído
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($_POST['accion'] === 'marcar_leido') {
        db()->prepare('UPDATE mensajes_contacto SET leido=1 WHERE id=?')->execute([(int)$_POST['id']]);
    }
    if ($_POST['accion'] === 'eliminar') {
        db()->prepare('DELETE FROM mensajes_contacto WHERE id=?')->execute([(int)$_POST['id']]);
        flash('success', 'Mensaje eliminado.');
    }
    redirect(BASE_URL . '/admin/mensajes.php');
}

// Ver detalle
$detalle = null;
if (isset($_GET['id'])) {
    $s = db()->prepare('SELECT * FROM mensajes_contacto WHERE id=?');
    $s->execute([(int)$_GET['id']]);
    $detalle = $s->fetch();
    if ($detalle && !$detalle['leido']) {
        db()->prepare('UPDATE mensajes_contacto SET leido=1 WHERE id=?')->execute([$detalle['id']]);
    }
}

$pagina     = max(1, (int)($_GET['p'] ?? 1));
$por_pagina = 15;
$offset     = ($pagina - 1) * $por_pagina;
$total      = db()->query("SELECT COUNT(*) FROM mensajes_contacto")->fetchColumn();
$msgs = db()->prepare("SELECT * FROM mensajes_contacto ORDER BY created_at DESC LIMIT $por_pagina OFFSET $offset");
$msgs->execute();
$msgs = $msgs->fetchAll();
$total_pags = ceil($total / $por_pagina);

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Mensajes | <?= SITIO_NOMBRE ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
</head>
<body class="admin-body">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-topbar">
    <h1>Buzón de mensajes</h1>
    <span style="font-size:.85rem;color:var(--gris-texto);">
      <?= $mensajes_nuevos ?> sin leer · <?= $total ?> en total
    </span>
  </div>
  <div class="admin-content">

    <?php if ($flash): ?>
    <div class="alerta alerta-<?= e($flash['tipo']) ?>" data-auto-close><?= e($flash['msg']) ?></div>
    <?php endif; ?>

    <?php if ($detalle): ?>
    <!-- ── Detalle del mensaje ── -->
    <div style="margin-bottom:1.5rem;">
      <a href="mensajes.php" class="btn btn-outline btn-sm">← Volver al buzón</a>
    </div>
    <div class="form-card">
      <div class="form-card-header"><span>✉️</span><h2><?= e($detalle['asunto']) ?></h2></div>
      <div class="form-card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
          <div>
            <p style="font-size:.75rem;color:var(--gris-texto);font-weight:600;text-transform:uppercase;letter-spacing:.06em;">De</p>
            <p style="font-weight:600;color:var(--azul-oscuro);"><?= e($detalle['nombre']) ?></p>
            <a href="mailto:<?= e($detalle['email']) ?>" style="font-size:.875rem;"><?= e($detalle['email']) ?></a>
          </div>
          <div>
            <p style="font-size:.75rem;color:var(--gris-texto);font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Recibido</p>
            <p style="font-size:.875rem;color:var(--negro-texto);"><?= fecha_es(date('Y-m-d', strtotime($detalle['created_at']))) ?>, <?= date('H:i', strtotime($detalle['created_at'])) ?></p>
          </div>
        </div>
        <div style="background:var(--blanco-roto);border-radius:var(--radio);padding:1.5rem;
                    border:1px solid var(--gris-borde);line-height:1.85;font-size:.95rem;">
          <?= nl2br(e($detalle['mensaje'])) ?>
        </div>
        <div style="display:flex;gap:1rem;margin-top:1.5rem;flex-wrap:wrap;">
          <a href="mailto:<?= e($detalle['email']) ?>?subject=Re: <?= urlencode($detalle['asunto']) ?>"
             class="btn btn-primario btn-sm">Responder por correo</a>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="accion" value="eliminar">
            <input type="hidden" name="id" value="<?= $detalle['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm"
                    data-confirm="¿Eliminar este mensaje?">Eliminar</button>
          </form>
        </div>
      </div>
    </div>

    <?php else: ?>
    <!-- ── Lista de mensajes ── -->
    <table class="tabla-admin">
      <thead>
        <tr><th style="width:5%"></th><th>Remitente</th><th>Asunto</th><th>Fecha</th><th>Acción</th></tr>
      </thead>
      <tbody>
        <?php foreach ($msgs as $m): ?>
        <tr style="<?= !$m['leido'] ? 'background:#fafaf7;' : '' ?>">
          <td style="text-align:center;">
            <?php if (!$m['leido']): ?>
              <span style="display:inline-block;width:8px;height:8px;background:var(--dorado);border-radius:50%;"></span>
            <?php endif; ?>
          </td>
          <td>
            <strong style="font-size:.875rem;<?= !$m['leido'] ? 'color:var(--azul-oscuro);' : 'color:var(--gris-texto);' ?>">
              <?= e($m['nombre']) ?>
            </strong><br>
            <span style="font-size:.78rem;color:var(--gris-texto);"><?= e($m['email']) ?></span>
          </td>
          <td style="font-size:.875rem;<?= !$m['leido'] ? 'font-weight:600;' : '' ?>">
            <?= e(mb_substr($m['asunto'], 0, 55)) ?>
          </td>
          <td style="font-size:.78rem;color:var(--gris-texto);white-space:nowrap;">
            <?= date('d/m/Y H:i', strtotime($m['created_at'])) ?>
          </td>
          <td>
            <div class="acciones">
              <a href="mensajes.php?id=<?= $m['id'] ?>" class="btn btn-outline btn-sm">Leer</a>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm"
                        data-confirm="¿Eliminar este mensaje?">✕</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$msgs): ?>
        <tr><td colspan="5" class="text-center text-muted" style="padding:2rem;">No hay mensajes.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php if ($total_pags > 1): ?>
    <div class="paginacion" style="margin-top:1.5rem;">
      <?php for ($i=1; $i<=$total_pags; $i++): ?>
        <?php if ($i===$pagina): ?>
          <span class="actual"><?= $i ?></span>
        <?php else: ?>
          <a href="?p=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
    <?php endif; ?>

    <?php endif; ?>
  </div>
</main>
<script src="<?= BASE_URL ?>/public/js/main.js"></script>
<script src="<?= BASE_URL ?>/public/js/admin.js"></script>
</body>
</html>
