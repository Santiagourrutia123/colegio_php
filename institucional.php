<?php
require_once __DIR__ . '/includes/config.php';
$nav_actual  = 'institucional';
$page_titulo = 'Institucional';
$page_desc   = 'Misión, visión y valores de la I.E. Miguel Ángel Guerrero Garcés';
include 'includes/header.php';
?>

<div class="breadcrumb">
  <div class="container">
    <div class="breadcrumb-inner">
      <a href="index.php">Inicio</a>
      <span class="sep">›</span>
      <span class="current">Institucional</span>
    </div>
  </div>
</div>

<!-- Banner institucional -->
<section style="background:var(--azul-oscuro);padding:3.5rem 0;">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center;">
      <div>
        <span class="label-seccion" style="color:var(--dorado);">Nuestra institución</span>
        <h1 style="color:var(--blanco);margin-top:0.25rem;line-height:1.2;">
          Institución Educativa<br>Miguel Ángel Guerrero Garcés
        </h1>
        <div class="divider-dorado" style="margin:1rem 0;"></div>
        <p style="color:rgba(255,255,255,0.72);font-size:1rem;line-height:1.8;">
          Más de tres décadas formando ciudadanos íntegros, con compromiso social
          y excelencia académica, preparados para enfrentar los retos del siglo XXI.
        </p>
      </div>
      <div style="text-align:center;">
        <div style="width:140px;height:140px;background:var(--dorado);border-radius:50%;
                    display:flex;align-items:center;justify-content:center;margin:0 auto;
                    font-family:var(--fuente-titulo);font-size:3rem;font-weight:700;
                    color:var(--azul-oscuro);
                    box-shadow:0 0 0 12px rgba(201,168,76,0.15),0 0 0 24px rgba(201,168,76,0.07);">
          IE
        </div>
        <p style="color:rgba(255,255,255,0.5);font-size:0.75rem;margin-top:1.5rem;letter-spacing:0.08em;">
          INSTITUCIÓN EDUCATIVA<br>MIGUEL ÁNGEL GUERRERO GARCÉS
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Misión y Visión -->
<section class="seccion">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">

      <!-- Misión -->
      <div style="background:var(--blanco);border-radius:var(--radio-lg);padding:2rem 2.2rem;
                  border:1px solid var(--gris-borde);box-shadow:var(--sombra-sm);
                  border-top:4px solid var(--azul-claro);">
        <div style="width:52px;height:52px;background:rgba(42,91,168,0.08);
                    border-radius:var(--radio);display:flex;align-items:center;
                    justify-content:center;font-size:1.5rem;margin-bottom:1.2rem;"></div>
        <h2 style="font-size:1.4rem;color:var(--azul-oscuro);margin-bottom:1rem;">Misión</h2>
        <p style="color:var(--gris-texto);line-height:1.85;font-size:0.95rem;">
          Somos una institución educativa comprometida con la formación integral de niños,
          niñas y jóvenes, ofreciendo una educación de calidad fundamentada en valores
          humanos, conocimiento científico,agricola y pensamiento crítico, que contribuya al
          desarrollo sostenible de la comunidad y la sociedad colombiana.
        </p>
      </div>

      <!-- Visión -->
      <div style="background:var(--blanco);border-radius:var(--radio-lg);padding:2rem 2.2rem;
                  border:1px solid var(--gris-borde);box-shadow:var(--sombra-sm);
                  border-top:4px solid var(--dorado);">
        <div style="width:52px;height:52px;background:rgba(201,168,76,0.1);
                    border-radius:var(--radio);display:flex;align-items:center;
                    justify-content:center;font-size:1.5rem;margin-bottom:1.2rem;">🔭</div>
        <h2 style="font-size:1.4rem;color:var(--azul-oscuro);margin-bottom:1rem;">Visión</h2>
        <p style="color:var(--gris-texto);line-height:1.85;font-size:0.95rem;">
          Para el año 2030 seremos reconocidos como una institución educativa líder en
          la región, destacada por la excelencia académica, la innovación pedagógica
          y el alto impacto social de nuestros egresados, formando ciudadanos capaces
          de transformar positivamente su entorno.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Valores -->
<section class="seccion seccion-gris">
  <div class="container">
    <div class="seccion-header centrado">
      <span class="label-seccion" style="justify-content:center;">Principios</span>
      <h2>Nuestros Valores</h2>
      <div class="divider-dorado"></div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;margin-top:2rem;">
      <?php
      $valores = [
        ['', 'Respeto',      'Valoramos la dignidad de cada persona en nuestra comunidad educativa.'],
        ['', 'Excelencia',   'Buscamos siempre la calidad en cada proceso académico y formativo.'],
        ['', 'Responsabilidad','Asumimos compromisos con la comunidad, el ambiente y la sociedad.'],
        ['', 'Innovación',   'Adoptamos nuevas metodologías para una educación pertinente.'],
        ['', 'Solidaridad',  'Fomentamos la cooperación y el apoyo mutuo entre todos.'],
        ['', 'Integridad',   'Actuamos con honestidad y coherencia en todos nuestros actos.'],
      ];
      foreach ($valores as [$icono, $nombre, $desc]):
      ?>
      <div style="background:var(--blanco);border-radius:var(--radio-lg);padding:1.75rem 1.5rem;
                  text-align:center;border:1px solid var(--gris-borde);box-shadow:var(--sombra-sm);
                  transition:transform var(--trans),box-shadow var(--trans);"
           onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--sombra-lg)'"
           onmouseout="this.style.transform='';this.style.boxShadow='var(--sombra-sm)'">
        <div style="font-size:2.2rem;margin-bottom:0.8rem;"><?= $icono ?></div>
        <h3 style="font-size:1rem;color:var(--azul-oscuro);margin-bottom:0.5rem;"><?= $nombre ?></h3>
        <p style="font-size:0.85rem;color:var(--gris-texto);line-height:1.6;"><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Himno / Símbolo (opcional) -->
<section class="seccion">
  <div class="container-sm">
    <div class="seccion-header centrado">
      <span class="label-seccion" style="justify-content:center;">Historia</span>
      <h2>Reseña Histórica</h2>
      <div class="divider-dorado"></div>
    </div>
    <div style="background:var(--blanco);border-radius:var(--radio-lg);padding:2.5rem;
                border:1px solid var(--gris-borde);box-shadow:var(--sombra-sm);margin-top:2rem;
                border-left:4px solid var(--dorado);">
      <p style="font-size:1rem;line-height:1.9;color:var(--gris-texto);">
        La Institución Educativa Miguel Ángel Guerrero Garcés fue fundada con el propósito
        de brindar educación de calidad a la comunidad. A lo largo de su historia ha formado
        generaciones de estudiantes comprometidos con el desarrollo de la región,
        manteniendo siempre su vocación de servicio y excelencia académica.
      </p>
      <p style="font-size:1rem;line-height:1.9;color:var(--gris-texto);margin-top:1rem;">
        Nombrada en honor al destacado líder comunitario Miguel Ángel Guerrero Garcés,
        la institución lleva su legado de compromiso social y educativo como estandarte
        de su labor formativa diaria.
      </p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
