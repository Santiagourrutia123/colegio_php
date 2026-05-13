<?php
require_once __DIR__ . '/includes/config.php';

$nav_actual  = 'contacto';
$page_titulo = 'Contacto';
$page_desc   = 'Comunícate con la Institución Educativa Miguel Ángel Guerrero Garcés';
$enviado = false;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nombre  = trim($_POST['nombre']  ?? '');
    $email   = trim($_POST['email']   ?? '');
    $asunto  = trim($_POST['asunto']  ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (!$nombre)              $errores[] = 'El nombre es obligatorio.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo electrónico no es válido.';
    if (!$asunto)              $errores[] = 'El asunto es obligatorio.';
    if (strlen($mensaje) < 10) $errores[] = 'El mensaje debe tener al menos 10 caracteres.';

    if (!$errores) {
        db()->prepare(
            'INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje) VALUES (?,?,?,?)'
        )->execute([$nombre, $email, $asunto, $mensaje]);
        $enviado = true;
    }
}

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
  <div class="container">
    <div class="breadcrumb-inner">
      <a href="index.php">Inicio</a>
      <span class="sep">›</span>
      <span class="current">Contacto</span>
    </div>
  </div>
</div>

<section class="seccion">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:4rem;align-items:start;">

      <!-- Información de contacto -->
      <div>
        <span class="label-seccion">Escríbenos</span>
        <h1 style="font-size:clamp(1.5rem,3vw,2rem);">Comunícate con nosotros</h1>
        <div class="divider-dorado mb-3"></div>
        <p class="text-muted">
          Estamos disponibles para atender tus consultas sobre matrículas,
          información académica o cualquier asunto institucional.
        </p>

        <div style="display:flex;flex-direction:column;gap:1.2rem;margin-top:2rem;">
          <div style="display:flex;gap:1rem;align-items:flex-start;">
            <div style="width:44px;height:44px;background:var(--dorado-bg);border-radius:var(--radio);
                        display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">📍</div>
            <div>
              <p style="font-weight:600;color:var(--azul-oscuro);margin-bottom:2px;">Dirección</p>
              <p class="text-muted" style="font-size:0.9rem;"><?= SITIO_DIRECCION ?></p>
            </div>
          </div>
          <div style="display:flex;gap:1rem;align-items:flex-start;">
            <div style="width:44px;height:44px;background:var(--dorado-bg);border-radius:var(--radio);
                        display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">📞</div>
            <div>
              <p style="font-weight:600;color:var(--azul-oscuro);margin-bottom:2px;">Teléfono</p>
              <p class="text-muted" style="font-size:0.9rem;"><?= SITIO_TELEFONO ?></p>
            </div>
          </div>
          <div style="display:flex;gap:1rem;align-items:flex-start;">
            <div style="width:44px;height:44px;background:var(--dorado-bg);border-radius:var(--radio);
                        display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">✉️</div>
            <div>
              <p style="font-weight:600;color:var(--azul-oscuro);margin-bottom:2px;">Correo electrónico</p>
              <p class="text-muted" style="font-size:0.9rem;"><?= SITIO_EMAIL ?></p>
            </div>
          </div>
          <div style="display:flex;gap:1rem;align-items:flex-start;">
            <div style="width:44px;height:44px;background:var(--dorado-bg);border-radius:var(--radio);
                        display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">🕐</div>
            <div>
              <p style="font-weight:600;color:var(--azul-oscuro);margin-bottom:2px;">Horario de atención</p>
              <p class="text-muted" style="font-size:0.9rem;">
                Lunes a viernes: 7:00 AM – 5:00 PM<br>
                
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulario -->
      <div>
        <?php if ($enviado): ?>
        <div style="text-align:center;padding:3rem 2rem;background:var(--blanco);
                    border-radius:var(--radio-lg);border:1px solid var(--gris-borde);">
          <div style="font-size:3rem;margin-bottom:1rem;">✅</div>
          <h3 style="color:var(--azul-oscuro);margin-bottom:0.75rem;">¡Mensaje enviado!</h3>
          <p class="text-muted">Gracias por comunicarte con nosotros. Te responderemos a la brevedad posible.</p>
          <a href="contacto.php" class="btn btn-outline mt-3">Enviar otro mensaje</a>
        </div>
        <?php else: ?>

        <?php if ($errores): ?>
        <div class="alerta alerta-error">
          <div>
            <strong>Por favor corrige los siguientes errores:</strong>
            <ul style="margin-top:6px;padding-left:1.2rem;">
              <?php foreach ($errores as $e): ?>
              <li style="font-size:0.88rem;"><?= e($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php endif; ?>

        <div class="form-card">
          <div class="form-card-header">
            <span>✉️</span>
            <h2>Formulario de contacto</h2>
          </div>
          <div class="form-card-body">
            <form method="POST" action="" novalidate>
              <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

              <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div class="form-group">
                  <label for="nombre">Nombre completo <span class="requerido">*</span></label>
                  <input type="text" id="nombre" name="nombre" class="form-control"
                         value="<?= e($_POST['nombre'] ?? '') ?>" required
                         placeholder="Tu nombre">
                </div>
                <div class="form-group">
                  <label for="email">Correo electrónico <span class="requerido">*</span></label>
                  <input type="email" id="email" name="email" class="form-control"
                         value="<?= e($_POST['email'] ?? '') ?>" required
                         placeholder="correo@ejemplo.com">
                </div>
              </div>

              <div class="form-group">
                <label for="asunto">Asunto <span class="requerido">*</span></label>
                <input type="text" id="asunto" name="asunto" class="form-control"
                       value="<?= e($_POST['asunto'] ?? '') ?>" required
                       placeholder="Motivo de tu consulta">
              </div>

              <div class="form-group">
                <label for="mensaje">Mensaje <span class="requerido">*</span></label>
                <textarea id="mensaje" name="mensaje" class="form-control"
                          rows="6" required
                          placeholder="Escribe tu mensaje aquí..."><?= e($_POST['mensaje'] ?? '') ?></textarea>
              </div>

              <button type="submit" class="btn btn-primario btn-full">
                Enviar mensaje
              </button>
            </form>
          </div>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<!-- Mapa (placeholder — reemplaza src con Google Maps embed real) -->
<div style="height:360px;background:var(--gris-suave);border-top:1px solid var(--gris-borde);position:relative;overflow:hidden;">
  <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
              flex-direction:column;gap:1rem;color:var(--gris-texto);">
    <span style="font-size:3rem;">🗺️</span>
    <p style="font-size:0.9rem;">Reemplaza este bloque con el iframe de Google Maps</p>
    <code style="font-size:0.75rem;background:var(--gris-borde);padding:4px 10px;border-radius:var(--radio);">
      &lt;iframe src="https://maps.google.com/..." width="100%" height="360" ...&gt;&lt;/iframe&gt;
    </code>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
