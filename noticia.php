<?php
require_once __DIR__ . '/includes/config.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . BASE_URL . '/noticias.php'); exit; }

$stmt = db()->prepare(
    "SELECT n.*, u.nombre AS autor_nombre
     FROM noticias n
     LEFT JOIN usuarios u ON n.autor_id = u.id
     WHERE n.id = ? AND n.publicado = 1"
);
$stmt->execute([$id]);
$n = $stmt->fetch();

if (!$n) { header('Location: ' . BASE_URL . '/noticias.php'); exit; }

// Otras noticias recientes (sidebar)
$otras = db()->prepare(
    "SELECT id, titulo, fecha_publicacion, imagen FROM noticias
     WHERE publicado=1 AND id != ?
     ORDER BY fecha_publicacion DESC LIMIT 4"
);
$otras->execute([$id]);
$otras = $otras->fetchAll();

$nav_actual  = 'noticias';
$page_titulo = $n['titulo'];
$page_desc   = truncar($n['cuerpo'], 20);

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
  <div class="container">
    <div class="breadcrumb-inner">
      <a href="index.php">Inicio</a>
      <span class="sep">›</span>
      <a href="noticias.php">Noticias</a>
      <span class="sep">›</span>
      <span class="current"><?= e(mb_substr($n['titulo'], 0, 40)) ?>…</span>
    </div>
  </div>
</div>

<section class="seccion">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 300px;gap:3rem;align-items:start;">

      <!-- Artículo principal -->
      <article>
        <header style="margin-bottom:2rem;">
          <time class="card-fecha" datetime="<?= e($n['fecha_publicacion']) ?>" style="font-size:0.8rem;">
            <?= fecha_es($n['fecha_publicacion']) ?>
          </time>
          <?php if ($n['autor_nombre']): ?>
            <span class="card-fecha" style="margin-left:1rem;">por <?= e($n['autor_nombre']) ?></span>
          <?php endif; ?>
          <h1 style="font-size:clamp(1.6rem,3.5vw,2.4rem);margin-top:0.5rem;line-height:1.2;">
            <?= e($n['titulo']) ?>
          </h1>
          <div class="divider-dorado" style="margin-top:1rem;"></div>
        </header>

        <?php if ($n['imagen']): ?>
        <figure style="margin-bottom:2rem;">
          <img src="<?= BASE_URL ?>/public/uploads/noticias/<?= e($n['imagen']) ?>"
               alt="<?= e($n['titulo']) ?>"
               style="width:100%;border-radius:var(--radio-lg);max-height:460px;object-fit:cover;">
        </figure>
        <?php endif; ?>

        <div style="font-size:1.05rem;line-height:1.85;color:var(--negro-texto);">
          <?= nl2br(e($n['cuerpo'])) ?>
        </div>

        <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--gris-borde);">
          <a href="noticias.php" class="btn btn-outline btn-sm">← Volver a noticias</a>
        </div>
      </article>

      <!-- Sidebar: otras noticias -->
      <aside>
        <div style="position:sticky;top:calc(var(--nav-h) + 1.5rem);">
          <h3 style="font-size:1rem;color:var(--azul-oscuro);margin-bottom:1.2rem;
                     padding-bottom:0.75rem;border-bottom:2px solid var(--gris-borde);">
            Otras noticias
          </h3>
          <?php foreach ($otras as $o): ?>
          <a href="noticia.php?id=<?= $o['id'] ?>"
             style="display:flex;gap:0.75rem;margin-bottom:1rem;text-decoration:none;
                    padding-bottom:1rem;border-bottom:1px solid var(--gris-suave);">
            <?php if ($o['imagen']): ?>
              <img src="<?= BASE_URL ?>/public/uploads/noticias/<?= e($o['imagen']) ?>"
                   alt=""
                   style="width:60px;height:60px;object-fit:cover;border-radius:var(--radio);flex-shrink:0;">
            <?php else: ?>
              <div style="width:60px;height:60px;background:var(--gris-suave);
                          border-radius:var(--radio);flex-shrink:0;"></div>
            <?php endif; ?>
            <div>
              <p style="font-size:0.82rem;font-weight:600;color:var(--azul-oscuro);
                        line-height:1.35;margin-bottom:3px;">
                <?= e(mb_substr($o['titulo'], 0, 55)) ?>…
              </p>
              <time style="font-size:0.72rem;color:var(--dorado);font-weight:600;">
                <?= date('d/m/Y', strtotime($o['fecha_publicacion'])) ?>
              </time>
            </div>
          </a>
          <?php endforeach; ?>
          <?php if (!$otras): ?>
            <p style="font-size:0.85rem;color:var(--gris-texto);">Sin más noticias.</p>
          <?php endif; ?>
        </div>
      </aside>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
