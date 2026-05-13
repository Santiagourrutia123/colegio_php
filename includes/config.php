<?php
// ============================================================
//  includes/config.php — Configuración central del proyecto
// ============================================================

// ── Conexión a la base de datos ──────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'colegio_magueg');
define('DB_USER', 'root');        // ← cambiar en producción
define('DB_PASS', '');            // ← cambiar en producción
define('DB_CHARSET', 'utf8mb4');

// ── Rutas del sitio ──────────────────────────────────────────
define('BASE_URL',  'http://localhost/colegio_php');   // ← ajustar
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_DIR', BASE_PATH . '/public/uploads/');
define('UPLOAD_URL', BASE_URL  . '/public/uploads/');

// ── Configuración general ────────────────────────────────────
define('SITIO_NOMBRE',   'I.E. Miguel Ángel Guerrero Garcés');
define('SITIO_SLOGAN',   'Educación con vocación');
define('SITIO_EMAIL',    'contacto@colegio.edu.co');
define('SITIO_TELEFONO', '+57 (xxx) xxx-xxxx');
define('SITIO_DIRECCION','Dirección de la institución');

// ── Tamaño máximo de archivos subidos (en bytes) ─────────────
define('MAX_IMG_SIZE',  5 * 1024 * 1024);   // 5 MB
define('MAX_PDF_SIZE', 10 * 1024 * 1024);   // 10 MB

// ── Zona horaria ─────────────────────────────────────────────
date_default_timezone_set('America/Bogota');
session_start();

// ── Conexión PDO ─────────────────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<p style="font-family:monospace;color:red;padding:2rem;">
                 Error de conexión: ' . htmlspecialchars($e->getMessage()) . '</p>');
        }
    }
    return $pdo;
}

// ── Helpers generales ────────────────────────────────────────
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function flash(string $tipo, string $msg): void {
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg];
}

function get_flash(): ?array {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function es_admin(): bool {
    return isset($_SESSION['usuario_id']) && isset($_SESSION['usuario_rol'])
        && in_array($_SESSION['usuario_rol'], ['admin', 'editor']);
}

function requerir_login(): void {
    if (!es_admin()) {
        flash('error', 'Debes iniciar sesión para acceder.');
        redirect(BASE_URL . '/admin/login.php');
    }
}

function requerir_admin(): void {
    requerir_login();
    if ($_SESSION['usuario_rol'] !== 'admin') {
        flash('error', 'No tienes permisos para esta acción.');
        redirect(BASE_URL . '/admin/index.php');
    }
}

function subir_imagen(array $archivo, string $carpeta = 'noticias'): string|false {
    $tipos_ok = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($archivo['type'], $tipos_ok))       return false;
    if ($archivo['size'] > MAX_IMG_SIZE)               return false;

    $ext      = pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $nombre   = uniqid('img_', true) . '.' . strtolower($ext);
    $destino  = UPLOAD_DIR . $carpeta . '/' . $nombre;

    if (!is_dir(UPLOAD_DIR . $carpeta)) {
        mkdir(UPLOAD_DIR . $carpeta, 0755, true);
    }
    return move_uploaded_file($archivo['tmp_name'], $destino) ? $nombre : false;
}

function subir_pdf(array $archivo): string|false {
    if ($archivo['type'] !== 'application/pdf') return false;
    if ($archivo['size'] > MAX_PDF_SIZE)        return false;

    $nombre  = uniqid('doc_', true) . '.pdf';
    $destino = UPLOAD_DIR . 'documentos/' . $nombre;

    if (!is_dir(UPLOAD_DIR . 'documentos')) {
        mkdir(UPLOAD_DIR . 'documentos', 0755, true);
    }
    return move_uploaded_file($archivo['tmp_name'], $destino) ? $nombre : false;
}

function fecha_es(string $fecha): string {
    $meses = ['', 'enero','febrero','marzo','abril','mayo','junio',
              'julio','agosto','septiembre','octubre','noviembre','diciembre'];
    [$y, $m, $d] = explode('-', $fecha);
    return (int)$d . ' de ' . $meses[(int)$m] . ' de ' . $y;
}

function truncar(string $texto, int $palabras = 25): string {
    $arr = explode(' ', strip_tags($texto));
    if (count($arr) <= $palabras) return $texto;
    return implode(' ', array_slice($arr, 0, $palabras)) . '…';
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Token CSRF inválido.');
    }
}
