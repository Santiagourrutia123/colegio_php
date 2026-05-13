# I.E. Miguel Ángel Guerrero Garcés — Plataforma Web
## Stack: PHP + MySQL + CSS + JavaScript Vanilla

---

## 📁 Estructura de archivos

```
colegio_php/
├── index.php                  ← Página de inicio (pública)
├── noticias.php               ← Lista de noticias (pública)
├── noticia.php                ← Detalle de noticia (pública)
├── institucional.php          ← Misión, visión, docentes
├── calendario.php             ← Calendario académico
├── documentos.php             ← Documentos descargables
├── contacto.php               ← Formulario de contacto
│
├── includes/
│   ├── config.php             ← BD, constantes, helpers
│   ├── header.php             ← Cabecera HTML + navbar
│   └── footer.php             ← Footer + cierre HTML
│
├── admin/
│   ├── login.php              ← Acceso al panel
│   ├── logout.php             ← Cierre de sesión
│   ├── index.php              ← Dashboard
│   ├── noticias.php           ← CRUD noticias
│   ├── documentos.php         ← CRUD documentos
│   ├── eventos.php            ← CRUD calendario
│   ├── mensajes.php           ← Buzón de contacto
│   ├── usuarios.php           ← Gestión de usuarios (solo admin)
│   └── partials/
│       └── sidebar.php        ← Sidebar reutilizable
│
├── public/
│   ├── css/
│   │   ├── main.css           ← Estilos del sitio público
│   │   └── admin.css          ← Estilos del panel
│   ├── js/
│   │   ├── main.js            ← Slider, menú, animaciones
│   │   └── admin.js           ← Lógica del panel
│   ├── img/
│   │   ├── banner1.jpg        ← Fotos del slider (agregar)
│   │   ├── banner2.jpg
│   │   └── banner3.jpg
│   └── uploads/
│       ├── noticias/          ← Imágenes subidas (auto-creado)
│       └── documentos/        ← PDFs subidos (auto-creado)
│
└── database.sql               ← Script de base de datos
```

---

## ⚙️ Requisitos del servidor

- PHP 8.0 o superior
- MySQL 5.7+ o MariaDB 10.3+
- Extensiones PHP: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`

---

## 🚀 Instalación paso a paso

### 1. Clonar / copiar el proyecto
```bash
# Copiar la carpeta colegio_php a la raíz de tu servidor web
# Para XAMPP: C:\xampp\htdocs\colegio_php
# Para Linux: /var/www/html/colegio_php
```

### 2. Crear la base de datos
```bash
# En phpMyAdmin o desde terminal:
mysql -u root -p < database.sql
```

### 3. Configurar la conexión
Edita `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'colegio_magueg');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('BASE_URL', 'http://localhost/colegio_php');
```

### 4. Permisos de carpetas (Linux)
```bash
chmod 755 public/uploads
chmod 755 public/uploads/noticias
chmod 755 public/uploads/documentos
```

### 5. Agregar imágenes del slider
Coloca 3 fotos del colegio en `public/img/`:
- `banner1.jpg`
- `banner2.jpg`
- `banner3.jpg`

### 6. Acceder al panel de administración
- URL: `http://localhost/colegio_php/admin/login.php`
- **Email:** `admin@colegio.edu.co`
- **Contraseña:** `Admin2025*`

> ⚠️ **Cambia la contraseña** inmediatamente después del primer acceso.

---

## 🔒 Seguridad implementada

- Contraseñas con `password_hash()` (bcrypt, cost 12)
- Protección CSRF en todos los formularios POST
- Prepared statements PDO (previene SQL injection)
- `htmlspecialchars()` en toda salida de datos
- Validación de tipos y tamaños de archivos subidos
- `session_regenerate_id()` al hacer login
- Delay anti-fuerza bruta en login fallido

---

## 📝 Credenciales por defecto

| Campo    | Valor                     |
|----------|---------------------------|
| Email    | admin@colegio.edu.co      |
| Password | Admin2025*                |
| Rol      | admin                     |

---

## 🛠️ Personalización rápida

Para cambiar el nombre, teléfono o dirección del colegio,
edita las constantes en `includes/config.php`:

```php
define('SITIO_NOMBRE',   'I.E. Miguel Ángel Guerrero Garcés');
define('SITIO_SLOGAN',   'Educación con vocación');
define('SITIO_EMAIL',    'contacto@colegio.edu.co');
define('SITIO_TELEFONO', '+57 (xxx) xxx-xxxx');
define('SITIO_DIRECCION','Dirección de la institución');
```

Para cambiar los colores, edita las variables CSS en `public/css/main.css`:

```css
:root {
  --azul-oscuro: #0D2545;   /* Color principal */
  --dorado:      #C9A84C;   /* Color de acento */
}
```
