<?php
require_once __DIR__ . '/includes/config.php';
$nav_actual  = 'documentos';
$page_titulo = 'Documentos';
$page_desc   = 'Documentos institucionales de la I.E. Miguel Ángel Guerrero Garcés';

$cat_f  = $_GET['cat'] ?? '';
$cats   = ['circular' => 'Circulares', 'convivencia' => 'Manual de Convivencia',
           'horario'  => 'Horarios',   'otro'        => 'Otros documentos'];

$where  = $cat_f ? "WHERE categoria = ?" : "";
$params = $cat_f ? [$cat_f] : [];

$docs = db()->prepare("SELECT * FROM documentos $where ORDER BY created_at DESC");
$docs->execute($params);
$docs = $docs->fetchAll();

include 'includes/header.php';
?>

<div class="breadcrumb">
  <div class="container">
    <div class="breadcrumb-inner">
      <a href="index.php">Inicio</a>
      <span class="sep">›</span>
      <span class="current">Documentos</span>
    </div>
  </div>
</div>

<section style="background:var(--azul-oscuro);padding:3rem 0 2.5rem;">
  <div class="container">
    <span class="label-seccion" style="color:var(--dorado);">Recursos institucionales</span>
    <h1 style="color:var(--blanco);margin-top:0.25rem;">Documentos Institucionales</h1>
    <div class="divider-dorado"></div>
    <p style="color:rgba(255,255,255,0.65);margin-top:0.75rem;font-size:0.95rem;">
      Accede y descarga los documentos oficiales de la institución.
    </p>
  </div>
</section>

<section class="seccion">
  <div class="container">

    <!-- Filtros de categoría -->
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:2rem;">
      <a href="documentos.php"
         class="badge <?= !$cat_f ? 'badge-azul' : 'badge-gris' ?>"
         style="padding:8px 18px;font-size:0.82rem;border-radius:20px;">
        Todos
      </a>
      <?php foreach ($cats as $key => $label): ?>
      <a href="?cat=<?= $key ?>"
         class="badge <?= $cat_f === $key ? 'badge-azul' : 'badge-gris' ?>"
         style="padding:8px 18px;font-size:0.82rem;border-radius:20px;">
        <?= $label ?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Lista de documentos -->
    <?php if ($docs): ?>
    <div style="display:flex;flex-direction:column;gap:0.85rem;">
      <?php foreach ($docs as $doc): ?>
      <div class="doc-item">
        <div class="doc-icono" aria-hidden="true">📄</div>
        <div style="flex:1;min-width:0;">
          <p class="doc-nombre"><?= e($doc['titulo']) ?></p>
          <div style="display:flex;gap:0.75rem;align-items:center;flex-wrap:wrap;margin-top:3px;">
            <?php if ($doc['descripcion']): ?>
              <span class="doc-meta"><?= e($doc['descripcion']) ?></span>
              <span style="color:var(--gris-borde);">·</span>
            <?php endif; ?>
            <span class="badge badge-gris" style="font-size:0.68rem;">
              <?= $cats[$doc['categoria']] ?? ucfirst(e($doc['categoria'])) ?>
            </span>
            <span class="doc-meta"><?= date('d/m/Y', strtotime($doc['created_at'])) ?></span>
          </div>
        </div>
        <a href="<?= BASE_URL ?>/public/uploads/documentos/<?= e($doc['archivo']) ?>"
           class="doc-link"
           target="_blank"
           rel="noopener"
           aria-label="Descargar <?= e($doc['titulo']) ?>">
          ⬇ Descargar
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <?php else: ?>
    <div class="vacío">
      <p>No hay documentos disponibles<?= $cat_f ? ' en esta categoría' : '' ?>.</p>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
