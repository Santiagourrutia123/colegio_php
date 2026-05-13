<?php
require_once __DIR__ . '/includes/config.php';
$nav_actual  = 'noticias';
$page_titulo = 'Noticias';
$page_desc   = 'Comunicados y noticias de la I.E. Miguel Ángel Guerrero Garcés';

$pagina     = max(1, (int)($_GET['p'] ?? 1));
$por_pagina = 9;
$offset     = ($pagina - 1) * $por_pagina;

$total    = db()->query("SELECT COUNT(*) FROM noticias WHERE publicado=1")->fetchColumn();
$noticias = db()->prepare(
    "SELECT n.*, u.nombre AS autor_nombre
     FROM noticias n
     LEFT JOIN usuarios u ON n.autor_id = u.id
     WHERE n.publicado = 1
     ORDER BY n.fecha_publicacion DESC
     LIMIT $por_pagina OFFSET $offset"
);
$noticias->execute();
$noticias    = $noticias->fetchAll();
$total_pags  = ceil($total / $por_pagina);

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
  <div class="container">
    <div class="breadcrumb-inner">
      <a href="index.php">Inicio</a>
      <span class="sep">›</span>
      <span class="current">Noticias</span>
    </div>
  </div>
</div>

<!-- Encabezado de sección -->
<section style="background:var(--azul-oscuro);padding:3rem 0 2.5rem;">
  <div class="container">
    <span class="label-seccion" style="color:var(--dorado);">Comunicados</span>
    <h1 style="color:var(--blanco);margin-top:0.25rem;">Noticias y Anuncios</h1>
    <div class="divider-dorado"></div>
    <p style="color:rgba(255,255,255,0.65);margin-top:0.75rem;max-width:520px;font-size:0.95rem;">
      Mantente informado sobre las actividades, comunicados y novedades de nuestra institución.
    </p>
  </div>
</section>

<section class="seccion">
  <div class="container">

    <?php if ($noticias): ?>
    <div class="noticias-grid">
      <?php foreach ($noticias as $n): ?>
      <article class="card-noticia">
        <?php if ($n['imagen']): ?>
          <img class="card-img"
               src="<?= BASE_URL ?>/public/uploads/noticias/<?= e($n['imagen']) ?>"
               alt="<?= e($n['titulo']) ?>"
               loading="lazy">
        <?php else: ?>
          <div class="card-img-placeholder" aria-hidden="true">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none"
                 stroke="rgba(255,255,255,0.25)" stroke-width="1.5">
              <rect x="3" y="3" width="18" height="18" rx="2"/>
              <circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
          </div>
        <?php endif; ?>
        <div class="card-body">
          <time class="card-fecha" datetime="<?= e($n['fecha_publicacion']) ?>">
            <?= fecha_es($n['fecha_publicacion']) ?>
          </time>
          <h2 class="card-titulo" style="font-size:1.05rem;"><?= e($n['titulo']) ?></h2>
          <p class="card-extracto"><?= e(truncar($n['cuerpo'], 28)) ?></p>
          <a href="noticia.php?id=<?= (int)$n['id'] ?>" class="card-link">Leer más</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- Paginación -->
    <?php if ($total_pags > 1): ?>
    <nav class="paginacion" aria-label="Paginación">
      <?php if ($pagina > 1): ?>
        <a href="?p=<?= $pagina - 1 ?>">‹</a>
      <?php endif; ?>
      <?php for ($i = 1; $i <= $total_pags; $i++): ?>
        <?php if ($i === $pagina): ?>
          <span class="actual"><?= $i ?></span>
        <?php else: ?>
          <a href="?p=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
      <?php if ($pagina < $total_pags): ?>
        <a href="?p=<?= $pagina + 1 ?>">›</a>
      <?php endif; ?>
    </nav>
    <?php endif; ?>

    <?php else: ?>
    <div class="vacío">
      <p>No hay noticias publicadas aún.</p>
      <a href="index.php" class="btn btn-outline mt-3">Volver al inicio</a>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
