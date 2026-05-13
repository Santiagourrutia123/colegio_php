<?php // admin/partials/sidebar.php ?>
<aside class="admin-sidebar" id="sidebar" aria-label="Menú de administración">
  <div class="admin-sidebar-header">
    <div class="sidebar-escudo">IE</div>
    <div class="sidebar-titulo"><?= SITIO_NOMBRE ?></div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section">General</div>
    <a href="<?= BASE_URL ?>/admin/index.php"
       class="sidebar-link <?= ($nav_actual??'') === 'dashboard' ? 'activo' : '' ?>">
      <span class="icon">🏠</span> Dashboard
    </a>
    <a href="<?= BASE_URL ?>/index.php" class="sidebar-link" target="_blank" rel="noopener">
      <span class="icon">🌐</span> Ver sitio
    </a>

    <div class="sidebar-section">Contenido</div>
    <a href="<?= BASE_URL ?>/admin/noticias.php"
       class="sidebar-link <?= ($nav_actual??'') === 'noticias' ? 'activo' : '' ?>">
      <span class="icon">📰</span> Noticias
    </a>
    <a href="<?= BASE_URL ?>/admin/noticias.php?nueva=1" class="sidebar-link">
      <span class="icon">✏️</span> Nueva noticia
    </a>
    <a href="<?= BASE_URL ?>/admin/documentos.php"
       class="sidebar-link <?= ($nav_actual??'') === 'documentos' ? 'activo' : '' ?>">
      <span class="icon">📄</span> Documentos
    </a>
    <a href="<?= BASE_URL ?>/admin/documentos.php?nuevo=1" class="sidebar-link">
      <span class="icon">⬆️</span> Subir documento
    </a>
    <a href="<?= BASE_URL ?>/admin/eventos.php"
       class="sidebar-link <?= ($nav_actual??'') === 'eventos' ? 'activo' : '' ?>">
      <span class="icon">📅</span> Calendario
    </a>
    <a href="<?= BASE_URL ?>/admin/eventos.php?nuevo=1" class="sidebar-link">
      <span class="icon">➕</span> Nuevo evento
    </a>

    <div class="sidebar-section">Comunicación</div>
    <a href="<?= BASE_URL ?>/admin/mensajes.php"
       class="sidebar-link <?= ($nav_actual??'') === 'mensajes' ? 'activo' : '' ?>">
      <span class="icon">✉️</span> Mensajes
      <?php if (($mensajes_nuevos ?? 0) > 0): ?>
        <span class="badge-count"><?= $mensajes_nuevos ?></span>
      <?php endif; ?>
    </a>

    <?php if (($_SESSION['usuario_rol'] ?? '') === 'admin'): ?>
    <div class="sidebar-section">Administración</div>
    <a href="<?= BASE_URL ?>/admin/usuarios.php"
       class="sidebar-link <?= ($nav_actual??'') === 'usuarios' ? 'activo' : '' ?>">
      <span class="icon">👥</span> Usuarios
    </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar">
        <?= strtoupper(substr($_SESSION['usuario_nombre'] ?? 'A', 0, 1)) ?>
      </div>
      <div class="user-info">
        <div class="user-nombre"><?= e($_SESSION['usuario_nombre'] ?? '') ?></div>
        <div class="user-rol"><?= ucfirst(e($_SESSION['usuario_rol'] ?? '')) ?></div>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/admin/logout.php"
       class="btn btn-sm"
       style="width:100%;justify-content:center;color:rgba(255,255,255,0.6);border-color:rgba(255,255,255,0.2);">
      Cerrar sesión
    </a>
  </div>
</aside>
