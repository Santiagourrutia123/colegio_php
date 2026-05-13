<?php
require_once __DIR__ . '/../includes/config.php';
requerir_login();

$nav_actual  = 'dashboard';
$page_titulo = 'Dashboard';

// Estadísticas rápidas
$total_noticias   = db()->query("SELECT COUNT(*) FROM noticias WHERE publicado=1")->fetchColumn();
$total_documentos = db()->query("SELECT COUNT(*) FROM documentos")->fetchColumn();
$total_eventos    = db()->query("SELECT COUNT(*) FROM eventos WHERE fecha_inicio >= CURDATE()")->fetchColumn();
$mensajes_nuevos  = db()->query("SELECT COUNT(*) FROM mensajes_contacto WHERE leido=0")->fetchColumn();

// Últimas 5 noticias
$ultimas_noticias = db()->query(
  "SELECT n.id, n.titulo, n.fecha_publicacion, n.publicado, u.nombre AS autor
   FROM noticias n
   LEFT JOIN usuarios u ON n.autor_id = u.id
   ORDER BY n.created_at DESC LIMIT 5"
)->fetchAll();

// Próximos eventos
$proximos_eventos = db()->query(
  "SELECT * FROM eventos WHERE fecha_inicio >= CURDATE() ORDER BY fecha_inicio ASC LIMIT 5"
)->fetchAll();

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | <?= SITIO_NOMBRE ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
</head>
<body class="admin-body">

<!-- ════ SIDEBAR ══════════════════════════════════════════════ -->
<aside class="admin-sidebar" id="sidebar" aria-label="Menú de administración">
  <div class="admin-sidebar-header">
    <div class="sidebar-escudo">IE</div>
    <div class="sidebar-titulo"><?= SITIO_NOMBRE ?></div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section">General</div>
    <a href="index.php"         class="sidebar-link activo">
      <span class="icon">🏠</span> Dashboard
    </a>
    <a href="<?= BASE_URL ?>/index.php" class="sidebar-link" target="_blank">
      <span class="icon">🌐</span> Ver sitio
    </a>

    <div class="sidebar-section">Contenido</div>
    <a href="noticias.php"      class="sidebar-link">
      <span class="icon">📰</span> Noticias
    </a>
    <a href="noticia_form.php"  class="sidebar-link">
      <span class="icon">✏️</span> Nueva noticia
    </a>
    <a href="documentos.php"    class="sidebar-link">
      <span class="icon">📄</span> Documentos
    </a>
    <a href="documento_form.php" class="sidebar-link">
      <span class="icon">⬆️</span> Subir documento
    </a>
    <a href="eventos.php"       class="sidebar-link">
      <span class="icon">📅</span> Calendario
    </a>
    <a href="evento_form.php"   class="sidebar-link">
      <span class="icon">➕</span> Nuevo evento
    </a>

    <div class="sidebar-section">Comunicación</div>
    <a href="mensajes.php" class="sidebar-link">
      <span class="icon">✉️</span> Mensajes
      <?php if ($mensajes_nuevos > 0): ?>
        <span class="badge-count"><?= $mensajes_nuevos ?></span>
      <?php endif; ?>
    </a>

    <?php if ($_SESSION['usuario_rol'] === 'admin'): ?>
    <div class="sidebar-section">Administración</div>
    <a href="usuarios.php" class="sidebar-link">
      <span class="icon">👥</span> Usuarios
    </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar">
        <?= strtoupper(substr($_SESSION['usuario_nombre'], 0, 1)) ?>
      </div>
      <div class="user-info">
        <div class="user-nombre"><?= e($_SESSION['usuario_nombre']) ?></div>
        <div class="user-rol"><?= ucfirst(e($_SESSION['usuario_rol'])) ?></div>
      </div>
    </div>
    <a href="logout.php" class="btn btn-sm" style="width:100%;text-align:center;justify-content:center;color:rgba(255,255,255,0.6);border-color:rgba(255,255,255,0.2);">
      Cerrar sesión
    </a>
  </div>
</aside>

<!-- ════ CONTENIDO PRINCIPAL ══════════════════════════════════ -->
<main class="admin-main">

  <!-- Topbar -->
  <div class="admin-topbar">
    <h1>Dashboard</h1>
    <div style="display:flex;align-items:center;gap:1rem;">
      <span style="font-size:0.82rem;color:var(--gris-texto);">
        <?= date('d/m/Y, H:i') ?>
      </span>
      <a href="noticia_form.php" class="btn btn-primario btn-sm">+ Nueva noticia</a>
    </div>
  </div>

  <div class="admin-content">

    <?php if ($flash): ?>
    <div class="alerta alerta-<?= e($flash['tipo']) ?>" data-auto-close role="alert">
      <?= e($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <!-- Estadísticas -->
    <div class="admin-stats">
      <div class="admin-stat-card">
        <div class="stat-icon azul">📰</div>
        <div>
          <span class="stat-card-num"><?= $total_noticias ?></span>
          <div class="stat-card-lbl">Noticias publicadas</div>
        </div>
      </div>
      <div class="admin-stat-card">
        <div class="stat-icon dorado">📄</div>
        <div>
          <span class="stat-card-num"><?= $total_documentos ?></span>
          <div class="stat-card-lbl">Documentos subidos</div>
        </div>
      </div>
      <div class="admin-stat-card">
        <div class="stat-icon verde">📅</div>
        <div>
          <span class="stat-card-num"><?= $total_eventos ?></span>
          <div class="stat-card-lbl">Eventos próximos</div>
        </div>
      </div>
      <div class="admin-stat-card">
        <div class="stat-icon rojo">✉️</div>
        <div>
          <span class="stat-card-num"><?= $mensajes_nuevos ?></span>
          <div class="stat-card-lbl">Mensajes sin leer</div>
        </div>
      </div>
    </div>

    <!-- Grid: Últimas noticias + Próximos eventos -->
    <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:1.5rem;">

      <!-- Tabla noticias recientes -->
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
          <h3 style="font-size:1rem;color:var(--azul-oscuro);">Noticias recientes</h3>
          <a href="noticias.php" class="btn btn-outline btn-sm">Ver todas</a>
        </div>
        <table class="tabla-admin">
          <thead>
            <tr>
              <th>Título</th>
              <th>Fecha</th>
              <th>Estado</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ultimas_noticias as $n): ?>
            <tr>
              <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                <?= e($n['titulo']) ?>
              </td>
              <td style="white-space:nowrap;font-size:0.82rem;color:var(--gris-texto);">
                <?= date('d/m/Y', strtotime($n['fecha_publicacion'])) ?>
              </td>
              <td>
                <span class="badge <?= $n['publicado'] ? 'badge-verde' : 'badge-gris' ?>">
                  <?= $n['publicado'] ? 'Publicado' : 'Borrador' ?>
                </span>
              </td>
              <td>
                <a href="noticia_form.php?id=<?= $n['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$ultimas_noticias): ?>
            <tr><td colspan="4" class="text-center text-muted" style="padding:1.5rem;">Sin noticias</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Próximos eventos -->
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
          <h3 style="font-size:1rem;color:var(--azul-oscuro);">Próximos eventos</h3>
          <a href="eventos.php" class="btn btn-outline btn-sm">Ver todos</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:0.7rem;">
          <?php foreach ($proximos_eventos as $ev): ?>
          <div style="background:var(--blanco);border-radius:var(--radio);padding:0.9rem 1rem;
                      border:1px solid var(--gris-borde);display:flex;align-items:center;gap:0.75rem;">
            <div style="min-width:42px;text-align:center;background:var(--azul-oscuro);
                        color:var(--blanco);border-radius:var(--radio);padding:5px;">
              <span style="font-family:var(--fuente-titulo);font-size:1.1rem;font-weight:700;display:block;">
                <?= date('d', strtotime($ev['fecha_inicio'])) ?>
              </span>
              <span style="font-size:0.58rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--dorado);">
                <?= strtoupper(date('M', strtotime($ev['fecha_inicio']))) ?>
              </span>
            </div>
            <div style="flex:1;overflow:hidden;">
              <p style="font-weight:600;font-size:0.875rem;color:var(--azul-oscuro);
                         overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin:0;">
                <?= e($ev['titulo']) ?>
              </p>
              <span class="badge badge-azul" style="font-size:0.65rem;margin-top:2px;">
                <?= ucfirst(e($ev['tipo'])) ?>
              </span>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$proximos_eventos): ?>
          <p class="text-muted" style="font-size:0.88rem;">No hay eventos próximos.</p>
          <?php endif; ?>
        </div>
        <div class="mt-3">
          <a href="evento_form.php" class="btn btn-primario btn-sm btn-full">+ Nuevo evento</a>
        </div>
      </div>

    </div>
  </div><!-- /.admin-content -->
</main>

<script src="<?= BASE_URL ?>/public/js/main.js"></script>
<script src="<?= BASE_URL ?>/public/js/admin.js"></script>
</body>
</html>
