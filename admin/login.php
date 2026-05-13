<?php
require_once __DIR__ . '/../includes/config.php';

// Si ya está logueado, redirigir al panel
if (es_admin()) {
    redirect(BASE_URL . '/admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Por favor completa todos los campos.';
    } else {
        $stmt = db()->prepare(
            'SELECT id, nombre, email, password, rol FROM usuarios
             WHERE email = ? AND activo = 1 LIMIT 1'
        );
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            // Login exitoso
            session_regenerate_id(true);
            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol']    = $usuario['rol'];
            flash('success', '¡Bienvenido, ' . $usuario['nombre'] . '!');
            redirect(BASE_URL . '/admin/index.php');
        } else {
            $error = 'Correo o contraseña incorrectos.';
            // Pequeño delay para frenar fuerza bruta
            sleep(1);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso Administrativo | <?= SITIO_NOMBRE ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
</head>
<body class="login-body">

<div class="login-wrap">

  <!-- Panel izquierdo: Branding -->
  <div class="login-brand">
    <div class="login-brand-inner">
      <div class="login-escudo">IE</div>
      <h1 class="login-nombre"><?= SITIO_NOMBRE ?></h1>
      <p class="login-slogan"><?= SITIO_SLOGAN ?></p>
      <div class="login-deco">
        <div></div><div></div><div></div>
      </div>
    </div>
  </div>

  <!-- Panel derecho: Formulario -->
  <div class="login-form-wrap">
    <div class="login-form-inner">

      <div style="margin-bottom:2rem;">
        <h2 class="login-titulo">Panel de Administración</h2>
        <p class="text-muted" style="font-size:0.9rem;">Ingresa tus credenciales para continuar</p>
      </div>

      <?php if ($error): ?>
      <div class="alerta alerta-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <div class="form-group">
          <label for="email">Correo electrónico <span class="requerido">*</span></label>
          <input type="email"
                 id="email"
                 name="email"
                 class="form-control"
                 value="<?= e($_POST['email'] ?? '') ?>"
                 placeholder="correo@colegio.edu.co"
                 required
                 autocomplete="email"
                 autofocus>
        </div>

        <div class="form-group">
          <label for="password">Contraseña <span class="requerido">*</span></label>
          <div style="position:relative;">
            <input type="password"
                   id="password"
                   name="password"
                   class="form-control"
                   placeholder="••••••••"
                   required
                   autocomplete="current-password"
                   style="padding-right:44px;">
            <button type="button"
                    id="toggle-pass"
                    aria-label="Mostrar contraseña"
                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                           background:none;border:none;cursor:pointer;color:var(--gris-texto);
                           font-size:1rem;padding:4px;">
              👁
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primario btn-full" style="margin-top:0.5rem;">
          Iniciar sesión
        </button>

      </form>

      <div style="margin-top:1.5rem;text-align:center;">
        <a href="<?= BASE_URL ?>/index.php"
           style="font-size:0.85rem;color:var(--gris-texto);">
          ← Volver al sitio público
        </a>
      </div>

    </div>
  </div>

</div>

<script>
// Toggle ver contraseña
document.getElementById('toggle-pass').addEventListener('click', function() {
  const inp = document.getElementById('password');
  inp.type = inp.type === 'password' ? 'text' : 'password';
  this.textContent = inp.type === 'password' ? '👁' : '🙈';
});
</script>
</body>
</html>
