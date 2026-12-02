<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['usuario_id'])) redirigir('dashboard.php');

$errores = [];
$nombre = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $nombre = trim((string)($_POST['nombre'] ?? ''));
    $correo = trim((string)($_POST['correo'] ?? ''));
    $clave = (string)($_POST['clave'] ?? '');
    $confirmar = (string)($_POST['confirmar_clave'] ?? '');

    if ($nombre === '' || mb_strlen($nombre) > 100) $errores[] = 'El nombre es obligatorio y no debe superar 100 caracteres.';
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 190) $errores[] = 'Ingresa un correo válido.';
    if (strlen($clave) < 8) $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    if ($clave !== $confirmar) $errores[] = 'Las contraseñas no coinciden.';

    if (!$errores) {
        $q = $pdo->prepare('SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1');
        $q->execute([$correo]);
        if ($q->fetch()) {
            $errores[] = 'Ese correo ya está registrado.';
        } else {
            $q = $pdo->prepare('INSERT INTO usuarios (nombre, correo, clave) VALUES (?, ?, ?)');
            $q->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int)$pdo->lastInsertId();
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_correo'] = $correo;
            flash('success', 'Cuenta creada correctamente. ¡Bienvenido/a!');
            redirigir('dashboard.php');
        }
    }
}
?>
<!doctype html><html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registro | TecnoStock</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/styles.css" rel="stylesheet"></head>
<body class="auth-page"><section class="auth-card">
<a class="text-decoration-none fw-bold fs-4 text-dark" href="index.php">📦 TECNOSTOCK</a>
<p class="text-primary small fw-bold mt-4 mb-1">SISTEMA DE INVENTARIO</p>
<h1 class="h3 fw-bold">Crear cuenta</h1><p class="text-secondary">Registra al encargado de inventario.</p>
<?php if ($errores): ?><div class="alert alert-danger"><?php foreach($errores as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" data-validate novalidate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label" for="nombre">Nombre completo</label><input class="form-control" id="nombre" name="nombre" maxlength="100" value="<?= e($nombre) ?>" required></div>
<div class="mb-3"><label class="form-label" for="correo">Correo</label><input class="form-control" id="correo" name="correo" type="email" maxlength="190" value="<?= e($correo) ?>" required></div>
<div class="mb-3"><label class="form-label" for="clave">Contraseña</label><input class="form-control" id="clave" name="clave" type="password" minlength="8" required><div class="form-text">Mínimo 8 caracteres.</div></div>
<div class="mb-3"><label class="form-label" for="confirmar_clave">Repetir contraseña</label><input class="form-control" id="confirmar_clave" name="confirmar_clave" type="password" minlength="8" required></div>
<button class="btn btn-primary w-100">Crear cuenta</button>
</form><p class="text-center mt-3 mb-0">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</section><script src="assets/validaciones.js"></script></body></html>
