<?php
require_once __DIR__ . '/includes/config.php';
$nav_actual  = 'calendario';
$page_titulo = 'Calendario Académico';
$page_desc   = 'Fechas importantes del año escolar de la I.E. Miguel Ángel Guerrero Garcés';

$anio    = (int)($_GET['anio'] ?? date('Y'));
$tipo_f  = $_GET['tipo'] ?? '';

$where   = "WHERE YEAR(fecha_inicio) = ?";
$params  = [$anio];
if ($tipo_f) { $where .= " AND tipo = ?"; $params[] = $tipo_f; }

$eventos = db()->prepare(
    "SELECT * FROM eventos $where ORDER BY fecha_inicio ASC"
);
$eventos->execute($params);
$eventos = $eventos->fetchAll();

$tipos_map = [
    'academico'  => ['label' => 'Académico',  'clase' => 'badge-azul'],
    'cultural'   => ['label' => 'Cultural',   'clase' => 'badge-dorado'],
    'vacaciones' => ['label' => 'Vacaciones', 'clase' => 'badge-verde'],
    'otro'       => ['label' => 'Otro',       'clase' => 'badge-gris'],
];

// Agrupar por mes
$por_mes = [];
foreach ($eventos as $ev) {
    $mes = date('Y-m', strtotime($ev['fecha_inicio']));
    $por_mes[$mes][] = $ev;
}

include 'includes/header.php';
?>

<div class="breadcrumb">
  <div class="container">
    <div class="breadcrumb-inner">
      <a href="index.php">Inicio</a>
      <span class="sep">›</span>
      <span class="current">Calendario Académico</span>
    </div>
  </div>
</div>

<section style="background:var(--azul-oscuro);padding:3rem 0 2.5rem;">
  <div class="container">
    <span class="label-seccion" style="color:var(--dorado);">Agenda escolar</span>
    <h1 style="color:var(--blanco);margin-top:0.25rem;">Calendario Académico <?= $anio ?></h1>
    <div class="divider-dorado"></div>
  </div>
</section>

<section class="seccion">
  <div class="container">

    <!-- Filtros -->
    <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;margin-bottom:2.5rem;
                padding:1rem 1.25rem;background:var(--blanco);border-radius:var(--radio-lg);
                border:1px solid var(--gris-borde);box-shadow:var(--sombra-sm);">
      <span style="font-size:0.85rem;font-weight:600;color:var(--azul-oscuro);">Filtrar:</span>

      <!-- Año -->
      <form method="GET" style="display:flex;gap:0.5rem;align-items:center;">
        <input type="hidden" name="tipo" value="<?= e($tipo_f) ?>">
        <select name="anio" class="form-control" style="width:auto;padding:7px 12px;"
                onchange="this.form.submit()">
          <?php for ($y = date('Y') - 1; $y <= date('Y') + 2; $y++): ?>
            <option value="<?= $y ?>" <?= $y === $anio ? 'selected' : '' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </form>

      <!-- Tipo -->
      <div style="display:flex;gap:6px;flex-wrap:wrap;">
        <a href="?anio=<?= $anio ?>"
           class="badge <?= !$tipo_f ? 'badge-azul' : 'badge-gris' ?>"
           style="padding:6px 14px;font-size:0.8rem;border-radius:20px;">
          Todos
        </a>
        <?php foreach ($tipos_map as $key => $info): ?>
        <a href="?anio=<?= $anio ?>&tipo=<?= $key ?>"
           class="badge <?= $tipo_f === $key ? $info['clase'] : 'badge-gris' ?>"
           style="padding:6px 14px;font-size:0.8rem;border-radius:20px;">
          <?= $info['label'] ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Eventos agrupados por mes -->
    <?php if ($por_mes): ?>

    <?php
    $nombres_mes = [
        '01'=>'Enero','02'=>'Febrero','03'=>'Marzo','04'=>'Abril',
        '05'=>'Mayo','06'=>'Junio','07'=>'Julio','08'=>'Agosto',
        '09'=>'Septiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre'
    ];
    ?>

    <?php foreach ($por_mes as $mes_key => $evs): ?>
    <?php [$anio_k, $mes_num] = explode('-', $mes_key); ?>
    <div style="margin-bottom:2.5rem;">
      <h2 style="font-size:1.15rem;color:var(--azul-oscuro);
                 display:flex;align-items:center;gap:12px;margin-bottom:1rem;">
        <span style="display:inline-block;background:var(--azul-oscuro);color:var(--blanco);
                     padding:4px 14px;border-radius:20px;font-size:0.8rem;font-weight:600;">
          <?= $nombres_mes[$mes_num] ?> <?= $anio_k ?>
        </span>
        <span style="flex:1;height:1px;background:var(--gris-borde);"></span>
      </h2>

      <div class="eventos-lista">
        <?php foreach ($evs as $ev): ?>
        <div class="evento">
          <div class="evento-fecha">
            <span class="evento-dia"><?= date('d', strtotime($ev['fecha_inicio'])) ?></span>
            <span class="evento-mes"><?= strtoupper(date('M', strtotime($ev['fecha_inicio']))) ?></span>
          </div>
          <div class="evento-info" style="flex:1;">
            <p class="evento-titulo"><?= e($ev['titulo']) ?></p>
            <?php if ($ev['descripcion']): ?>
              <p style="font-size:0.82rem;color:var(--gris-texto);margin-top:3px;">
                <?= e($ev['descripcion']) ?>
              </p>
            <?php endif; ?>
            <?php if ($ev['fecha_fin'] && $ev['fecha_fin'] !== $ev['fecha_inicio']): ?>
              <p style="font-size:0.75rem;color:var(--gris-texto);margin-top:3px;">
                Hasta: <?= fecha_es($ev['fecha_fin']) ?>
              </p>
            <?php endif; ?>
          </div>
          <span class="badge <?= $tipos_map[$ev['tipo']]['clase'] ?? 'badge-gris' ?>"
                style="flex-shrink:0;align-self:flex-start;">
            <?= $tipos_map[$ev['tipo']]['label'] ?? ucfirst(e($ev['tipo'])) ?>
          </span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <?php else: ?>
    <div class="vacío">
      <p>No hay eventos registrados para <?= $anio ?><?= $tipo_f ? ' en esta categoría' : '' ?>.</p>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
