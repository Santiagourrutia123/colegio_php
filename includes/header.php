<?php
// includes/header.php — Cabecera HTML completa
// Requiere: $page_titulo (string), $base_url (ya definido en config)
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($page_desc ?? 'Institución Educativa Miguel Ángel Guerrero Garcés') ?>">
  <title><?= e($page_titulo ?? 'Inicio') ?> | <?= SITIO_NOMBRE ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/main.css">
  <?php if (!empty($css_extra)): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/<?= e($css_extra) ?>">
  <?php endif; ?>
</head>
<body>

<?php
// Activa la clase "activo" en el nav
function nav_activo(string $pagina): string {
    global $nav_actual;
    return ($nav_actual ?? '') === $pagina ? ' activo' : '';
}

$flash = get_flash();
?>

<!-- ════ NAVBAR ════════════════════════════════════════════════ -->
<nav class="navbar" role="navigation" aria-label="Menú principal">
  <div class="container">
    <div class="navbar__inner">

      <!-- Marca / Logo -->
      <a href="<?= BASE_URL ?>/index.php" class="navbar__brand" aria-label="Inicio">
        <div class="brand-escudo" aria-hidden="true">IE</div>
        <div>
          <div class="brand-nombre"><?= SITIO_NOMBRE ?></div>
          <div class="brand-slogan"><?= SITIO_SLOGAN ?></div>
        </div>
      </a>

      <!-- Links de navegación -->
      <nav class="nav-links" id="nav-menu" aria-label="Navegación principal">
        <a href="<?= BASE_URL ?>/index.php"             class="<?= nav_activo('inicio') ?>">Inicio</a>
        <a href="<?= BASE_URL ?>/institucional.php"     class="<?= nav_activo('institucional') ?>">Institucional</a>
        <a href="<?= BASE_URL ?>/noticias.php"          class="<?= nav_activo('noticias') ?>">Noticias</a>
        <a href="<?= BASE_URL ?>/calendario.php"        class="<?= nav_activo('calendario') ?>">Calendario</a>
        <a href="<?= BASE_URL ?>/documentos.php"        class="<?= nav_activo('documentos') ?>">Documentos</a>
        <a href="<?= BASE_URL ?>/contacto.php"          class="<?= nav_activo('contacto') ?>">Contacto</a>

        <?php if (es_admin()): ?>
          <a href="<?= BASE_URL ?>/admin/index.php" class="btn-panel">⚙ Panel</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/admin/login.php" class="btn-panel">Acceder</a>
        <?php endif; ?>
      </nav>

      <!-- Botón hamburger (móvil) -->
      <button class="hamburger" id="hamburger"
              aria-controls="nav-menu"
              aria-expanded="false"
              aria-label="Abrir menú">
        <span></span><span></span><span></span>
      </button>

    </div>
  </div>
</nav>

<!-- ════ FLASH MESSAGES ════════════════════════════════════════ -->
<?php if ($flash): ?>
<div class="container" style="margin-top:1.2rem;">
  <div class="alerta alerta-<?= e($flash['tipo']) ?>" role="alert">
    <?= e($flash['msg']) ?>
  </div>
</div>
<?php endif; ?>
