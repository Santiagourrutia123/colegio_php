<?php
require_once __DIR__ . '/../includes/config.php';
requerir_admin(); // Solo el rol 'admin' puede gestionar usuarios

$nav_actual      = 'usuarios';
$mensajes_nuevos = db()->query("SELECT COUNT(*) FROM mensajes_contacto WHERE leido=0")->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar') {
        $id      = (int)($_POST['id'] ?? 0);
        $nombre  = trim($_POST['nombre']  ?? '');
        $email   = trim($_POST['email']   ?? '');
        $rol     = in_array($_POST['rol'] ?? '', ['admin','editor']) ? $_POST['rol'] : 'editor';
        $activo  = isset($_POST['activo']) ? 1 : 0;
        $pass    = trim($_POST['password'] ?? '');

        if (!$nombre || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Nombre y correo válido son obligatorios.');
            redirect(BASE_URL . '/admin/usuarios.php' . ($id ? "?id=$id" : '?nuevo=1'));
        }

        // Verificar email único
        $chk = db()->prepare('SELECT id FROM usuarios WHERE email=? AND id != ?');
        $chk->execute([$email, $id]);
        if ($chk->fetch()) { flash('error', 'Ese correo ya está registrado.'); redirect(BASE_URL . '/admin/usuarios.php' . ($id ? "?id=$id" : '?nuevo=1')); }

        if ($id) {
            if ($pass) {
                db()->prepare('UPDATE usuarios SET nombre=?,email=?,rol=?,activo=?,password=? WHERE id=?')
                   ->execute([$nombre, $email, $rol, $activo, password_hash($pass, PASSWORD_BCRYPT), $id]);
            } else {
                db()->prepare('UPDATE usuarios SET nombre=?,email=?,rol=?,activo=? WHERE id=?')
                   ->execute([$nombre, $email, $rol, $activo, $id]);
            }
            flash('success', 'Usuario actualizado.');
        } else {
            if (!$pass) { flash('error', 'La contraseña es obligatoria para nuevos usuarios.'); redirect(BASE_URL . '/admin/usuarios.php?nuevo=1'); }
            db()->prepare('INSERT INTO usuarios (nombre,email,password,rol,activo) VALUES (?,?,?,?,?)')
               ->execute([$nombre, $email, password_hash($pass, PASSWORD_BCRYPT), $rol, $activo]);
            flash('success', 'Usuario creado.');
        }
        redirect(BASE_URL . '/admin/usuarios.php');
    }

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['usuario_id']) { flash('error', 'No puedes eliminar tu propia cuenta.'); redirect(BASE_URL . '/admin/usuarios.php'); }
        db()->prepare('DELETE FROM usuarios WHERE id=?')->execute([$id]);
        flash('success', 'Usuario eliminado.');
        redirect(BASE_URL . '/admin/usuarios.php');
    }
}

$vista = isset($_GET['id']) || isset($_GET['nuevo']) ? 'form' : 'lista';
$usr = null;
if ($vista === 'form' && isset($_GET['id'])) {
    $s = db()->prepare('SELECT * FROM usuarios WHERE id=?');
    $s->execute([(int)$_GET['id']]);
    $usr = $s->fetch();
    if (!$usr) { flash('error', 'Usuario no encontrado.'); redirect(BASE_URL . '/admin/usuarios.php'); }
}

$flash = get_flash();
$page_titulo = $vista === 'form' ? ($usr ? 'Editar usuario' : 'Nuevo usuario') : 'Usuarios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= e($page_titulo) ?> | <?= SITIO_NOMBRE ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
</head>
<body class="admin-body">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="admin-main">
  <div class="admin-topbar">
    <h1><?= e($page_titulo) ?></h1>
    <div style="display:flex;gap:.75rem;">
      <?php if ($vista === 'form'): ?>
        <a href="usuarios.php" class="btn btn-outline btn-sm">← Lista</a>
      <?php else: ?>
        <a href="usuarios.php?nuevo=1" class="btn btn-primario btn-sm">+ Nuevo usuario</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="admin-content">

    <?php if ($flash): ?>
    <div class="alerta alerta-<?= e($flash['tipo']) ?>" data-auto-close><?= e($flash['msg']) ?></div>
    <?php endif; ?>

    <?php if ($vista === 'lista'): ?>
    <table class="tabla-admin">
      <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Creado</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php
        $usuarios = db()->query("SELECT * FROM usuarios ORDER BY created_at ASC")->fetchAll();
        foreach ($usuarios as $u):
        ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:8px;">
              <div style="width:32px;height:32px;background:rgba(42,91,168,.1);border-radius:50%;
                          display:flex;align-items:center;justify-content:center;font-weight:600;
                          font-size:.8rem;color:var(--azul-claro);flex-shrink:0;">
                <?= strtoupper(substr($u['nombre'],0,1)) ?>
              </div>
              <strong style="font-size:.9rem;"><?= e($u['nombre']) ?></strong>
              <?php if ($u['id'] === (int)$_SESSION['usuario_id']): ?>
                <span class="badge badge-dorado" style="font-size:.65rem;">Tú</span>
              <?php endif; ?>
            </div>
          </td>
          <td style="font-size:.85rem;"><?= e($u['email']) ?></td>
          <td><span class="badge <?= $u['rol']==='admin'?'badge-azul':'badge-gris' ?>"><?= ucfirst(e($u['rol'])) ?></span></td>
          <td><span class="badge <?= $u['activo']?'badge-verde':'badge-rojo' ?>"><?= $u['activo']?'Activo':'Inactivo' ?></span></td>
          <td style="font-size:.78rem;color:var(--gris-texto);"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
          <td>
            <div class="acciones">
              <a href="usuarios.php?id=<?= $u['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
              <?php if ($u['id'] !== (int)$_SESSION['usuario_id']): ?>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm"
                        data-confirm="¿Eliminar este usuario?">Eliminar</button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php else: ?>
    <div class="form-card">
      <div class="form-card-header"><span>👤</span><h2><?= $usr ? 'Editar usuario' : 'Nuevo usuario' ?></h2></div>
      <div class="form-card-body">
        <form method="POST" action="usuarios.php" novalidate>
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="accion" value="guardar">
          <input type="hidden" name="id" value="<?= (int)($usr['id'] ?? 0) ?>">

          <div class="form-grid-2">
            <div class="form-group">
              <label for="nombre">Nombre completo <span class="requerido">*</span></label>
              <input type="text" id="nombre" name="nombre" class="form-control"
                     value="<?= e($usr['nombre'] ?? '') ?>" required placeholder="Nombre del usuario">
            </div>
            <div class="form-group">
              <label for="email">Correo electrónico <span class="requerido">*</span></label>
              <input type="email" id="email" name="email" class="form-control"
                     value="<?= e($usr['email'] ?? '') ?>" required placeholder="correo@ejemplo.com">
            </div>
            <div class="form-group">
              <label for="rol">Rol</label>
              <select id="rol" name="rol" class="form-control">
                <option value="editor" <?= ($usr['rol'] ?? '') === 'editor' ? 'selected' : '' ?>>Editor</option>
                <option value="admin"  <?= ($usr['rol'] ?? '') === 'admin'  ? 'selected' : '' ?>>Administrador</option>
              </select>
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:1.25rem;">
              <label class="form-check">
                <input type="checkbox" name="activo" value="1" <?= ($usr['activo'] ?? 1) ? 'checked' : '' ?>>
                Usuario activo
              </label>
            </div>
          </div>
          <div class="form-grid-2">
            <div class="form-group">
              <label for="password">
                Contraseña <?= $usr ? '<small class="text-muted">(dejar vacío para no cambiar)</small>' : '<span class="requerido">*</span>' ?>
              </label>
              <input type="password" id="password" name="password" class="form-control"
                     placeholder="Mínimo 8 caracteres" <?= !$usr ? 'required' : '' ?> minlength="8">
            </div>
          </div>
          <div style="display:flex;gap:1rem;margin-top:.5rem;">
            <button type="submit" class="btn btn-primario"><?= $usr ? 'Guardar cambios' : 'Crear usuario' ?></button>
            <a href="usuarios.php" class="btn btn-outline">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>

  </div>
</main>
<script src="<?= BASE_URL ?>/public/js/main.js"></script>
<script src="<?= BASE_URL ?>/public/js/admin.js"></script>
</body>
</html>
