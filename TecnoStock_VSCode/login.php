<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['usuario_id'])) redirigir('dashboard.php');
$error = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $correo = trim((string)($_POST['correo'] ?? ''));
    $clave = (string)($_POST['clave'] ?? '');

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $clave === '') {
        $error = 'Correo o contraseña incorrectos.';
    } else {
        $q = $pdo->prepare("SELECT id_usuario, nombre, correo, clave FROM usuarios WHERE correo = ? AND estado = 'ACTIVO' LIMIT 1");
        $q->execute([$correo]);
        $usuario = $q->fetch();
        if ($usuario && password_verify($clave, $usuario['clave'])) {
            if (password_needs_rehash($usuario['clave'], PASSWORD_DEFAULT)) {
                $up = $pdo->prepare('UPDATE usuarios SET clave = ? WHERE id_usuario = ?');
                $up->execute([password_hash($clave, PASSWORD_DEFAULT), $usuario['id_usuario']]);
            }
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int)$usuario['id_usuario'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_correo'] = $usuario['correo'];
            redirigir('dashboard.php');
        }
        $error = 'Correo o contraseña incorrectos.';
    }
}
?>
<!doctype html><html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Iniciar sesión | TecnoStock</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/styles.css" rel="stylesheet"></head>
<body class="auth-page"><section class="auth-card">
<a class="text-decoration-none fw-bold fs-4 text-dark" href="index.php">📦 TECNOSTOCK</a>
<p class="text-primary small fw-bold mt-4 mb-1">SISTEMA DE INVENTARIO</p>
<h1 class="h3 fw-bold">Bienvenido</h1><p class="text-secondary">Ingresa con tu cuenta para administrar el inventario.</p>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (isset($_GET['salida'])): ?><div class="alert alert-success">Sesión cerrada correctamente.</div><?php endif; ?>
<form method="post" data-validate novalidate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label" for="correo">Correo electrónico</label><input class="form-control" id="correo" name="correo" type="email" value="<?= e($correo) ?>" autocomplete="username" required></div>
<div class="mb-3"><label class="form-label" for="clave">Contraseña</label><input class="form-control" id="clave" name="clave" type="password" autocomplete="current-password" required></div>
<button class="btn btn-primary w-100">Iniciar sesión</button>
</form><div class="alert alert-light border mt-3 mb-0 small"><strong>Acceso de demostración</strong><br>demo@tecnostock.local<br>Contraseña: Demo1234!</div><p class="text-center mt-3 mb-0">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</section><script src="assets/validaciones.js"></script></body></html>
