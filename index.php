<?php
require_once __DIR__ . '/includes/config.php';

$nav_actual  = 'inicio';
$page_titulo = 'Inicio';
$page_desc   = 'Bienvenidos a la Institución Educativa Miguel Ángel Guerrero Garcés';

// ── Datos para la página ─────────────────────────────────────
$noticias = db()->query(
  "SELECT n.*, u.nombre AS autor_nombre
   FROM noticias n
   LEFT JOIN usuarios u ON n.autor_id = u.id
   WHERE n.publicado = 1
   ORDER BY n.fecha_publicacion DESC
   LIMIT 6"
)->fetchAll();

$eventos = db()->query(
  "SELECT * FROM eventos
   WHERE fecha_inicio >= CURDATE()
   ORDER BY fecha_inicio ASC
   LIMIT 5"
)->fetchAll();

$documentos = db()->query(
  "SELECT * FROM documentos
   ORDER BY created_at DESC
   LIMIT 4"
)->fetchAll();

include 'includes/header.php';
?>

<!-- ════ HERO SLIDER ═══════════════════════════════════════════ -->
<section class="hero" aria-label="Banner principal">
  <div class="slider-wrap container">

    <!-- Slide 1 -->
    <div class="slide activo" role="group" aria-label="Slide 1 de 3">
      <div class="slide-bg" style="background-image:url('public/img/banner1.jpg')"></div>
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-label">Bienvenidos</span>
        <h1 class="slide-titulo">Formando líderes<br>con valores</h1>
        <p class="slide-texto">
          Educación integral de calidad para el desarrollo humano
          y académico de nuestra comunidad.
        </p>
        <div class="slide-botones">
          <a href="institucional.php" class="btn btn-primario">Conócenos</a>
          <a href="noticias.php"      class="btn btn-ghost">Ver noticias</a>
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="slide" role="group" aria-label="Slide 2 de 3">
      <div class="slide-bg" style="background-image:url('public/img/banner2.jpg')"></div>
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-label">Calendario Académico</span>
        <h1 class="slide-titulo">Fechas importantes<br>del año escolar</h1>
        <p class="slide-texto">
          Mantente al día con actividades, eventos y fechas clave
          del calendario académico.
        </p>
        <a href="calendario.php" class="btn btn-primario">Ver calendario</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="slide" role="group" aria-label="Slide 3 de 3">
      <div class="slide-bg" style="background-image:url('public/img/banner3.jpg')"></div>
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-label">Documentos</span>
        <h1 class="slide-titulo">Circulares y documentos<br>disponibles en línea</h1>
        <p class="slide-texto">
          Accede al Manual de Convivencia, circulares y demás
          documentos desde cualquier dispositivo.
        </p>
        <a href="documentos.php" class="btn btn-primario">Ver documentos</a>
      </div>
    </div>

  </div>
  <!-- Dots -->
  <div class="slider-dots" role="tablist" aria-label="Control del slider">
    <button class="dot activo" data-slide="0" aria-label="Slide 1"></button>
    <button class="dot"        data-slide="1" aria-label="Slide 2"></button>
    <button class="dot"        data-slide="2" aria-label="Slide 3"></button>
  </div>
</section>

<!-- ════ ESTADÍSTICAS ══════════════════════════════════════════ -->
<div class="stats-bar" aria-label="Datos institucionales">
  <div class="container">
    <div class="stats-grid">
      <div class="stat">
        <span class="stat-num" data-target="150" data-sufijo="+">150+</span>
        <span class="stat-lbl">Estudiantes</span>
      </div>
      <div class="stat">
        <span class="stat-num" data-target="14">14+</span>
        <span class="stat-lbl">Docentes</span>
      </div>
      <div class="stat">
        <span class="stat-num" data-target="30" data-sufijo="+">30+</span>
        <span class="stat-lbl">Años de historia</span>
      </div>
      <div class="stat">
        <span class="stat-num" data-target="12">12</span>
        <span class="stat-lbl">Grados escolares</span>
      </div>
    </div>
  </div>
</div>

<!-- ════ ÚLTIMAS NOTICIAS ══════════════════════════════════════ -->
<section class="seccion" aria-labelledby="titulo-noticias">
  <div class="container">
    <div class="seccion-header">
      <span class="label-seccion">Comunicados</span>
      <h2 id="titulo-noticias">Últimas Noticias</h2>
      <div class="divider-dorado"></div>
    </div>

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
                 stroke="rgba(255,255,255,0.28)" stroke-width="1.5">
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
          <h3 class="card-titulo"><?= e($n['titulo']) ?></h3>
          <p class="card-extracto"><?= e(truncar($n['cuerpo'], 28)) ?></p>
          <a href="noticia.php?id=<?= (int)$n['id'] ?>" class="card-link">Leer más</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
      <a href="noticias.php" class="btn btn-outline">Ver todas las noticias</a>
    </div>

    <?php else: ?>
    <div class="vacío"><p>No hay noticias publicadas aún.</p></div>
    <?php endif; ?>
  </div>
</section>

<!-- ════ EVENTOS Y DOCUMENTOS ══════════════════════════════════ -->
<section class="seccion seccion-gris">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:3.5rem;align-items:start;">

      <!-- Próximos eventos -->
      <div>
        <div class="seccion-header">
          <span class="label-seccion">Agenda</span>
          <h2>Próximos Eventos</h2>
          <div class="divider-dorado"></div>
        </div>

        <?php if ($eventos): ?>
        <div class="eventos-lista">
          <?php foreach ($eventos as $ev): ?>
          <div class="evento">
            <div class="evento-fecha">
              <span class="evento-dia"><?= date('d', strtotime($ev['fecha_inicio'])) ?></span>
              <span class="evento-mes"><?= strtoupper(date('M', strtotime($ev['fecha_inicio']))) ?></span>
            </div>
            <div class="evento-info">
              <p class="evento-titulo"><?= e($ev['titulo']) ?></p>
              <span class="evento-tipo badge badge-<?= $ev['tipo'] === 'academico' ? 'azul' : 'dorado' ?>">
                <?= ucfirst(e($ev['tipo'])) ?>
              </span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="mt-3">
          <a href="calendario.php" class="btn btn-outline btn-sm">Ver calendario completo</a>
        </div>
        <?php else: ?>
        <p class="text-muted">No hay eventos próximos.</p>
        <?php endif; ?>
      </div>

      <!-- Documentos recientes -->
      <div>
        <div class="seccion-header">
          <span class="label-seccion">Recursos</span>
          <h2>Documentos Recientes</h2>
          <div class="divider-dorado"></div>
        </div>

        <?php if ($documentos): ?>
        <div style="display:flex;flex-direction:column;gap:0.8rem;">
          <?php foreach ($documentos as $doc): ?>
          <div class="doc-item">
            <div class="doc-icono" aria-hidden="true">📄</div>
            <div>
              <p class="doc-nombre"><?= e($doc['titulo']) ?></p>
              <span class="doc-meta"><?= ucfirst(e($doc['categoria'])) ?> · <?= date('d/m/Y', strtotime($doc['created_at'])) ?></span>
            </div>
            <a href="<?= BASE_URL ?>/public/uploads/documentos/<?= e($doc['archivo']) ?>"
               class="doc-link"
               target="_blank"
               rel="noopener"
               aria-label="Descargar <?= e($doc['titulo']) ?>">
              Descargar
            </a>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="mt-3">
          <a href="documentos.php" class="btn btn-outline btn-sm">Ver todos los documentos</a>
        </div>
        <?php else: ?>
        <p class="text-muted">No hay documentos disponibles.</p>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<!-- ════ CTA CONTACTO ══════════════════════════════════════════ -->
<section class="seccion seccion-azul" aria-labelledby="titulo-cta">
  <div class="container text-center">
    <span class="label-seccion" style="justify-content:center;color:var(--dorado);">¿Tienes preguntas?</span>
    <h2 id="titulo-cta" style="color:var(--blanco);">Estamos aquí para ayudarte</h2>
    <p style="color:rgba(255,255,255,0.7);max-width:480px;margin:1rem auto 2rem;">
      Comunícate con nosotros para cualquier consulta sobre matrículas,
      eventos o información institucional.
    </p>
    <a href="contacto.php" class="btn btn-primario btn-lg">Contáctanos</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
