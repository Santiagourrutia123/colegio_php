<?php
// admin/logout.php
require_once __DIR__ . '/../includes/config.php';
$_SESSION = [];
session_destroy();
flash('info', 'Has cerrado sesión correctamente.');
redirect(BASE_URL . '/admin/login.php');
