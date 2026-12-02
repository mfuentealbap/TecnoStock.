<?php
$tituloPagina = $tituloPagina ?? 'TecnoStock';
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($tituloPagina) ?> | TecnoStock</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">📦 TECNOSTOCK</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link <?= $paginaActual==='dashboard.php'?'active':'' ?>" href="dashboard.php">Panel</a></li>
        <li class="nav-item"><a class="nav-link <?= in_array($paginaActual,['productos.php','producto_form.php'],true)?'active':'' ?>" href="productos.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link <?= $paginaActual==='categorias.php'?'active':'' ?>" href="categorias.php">Categorías</a></li>
        <li class="nav-item"><a class="nav-link <?= in_array($paginaActual,['movimientos.php','movimiento_nuevo.php'],true)?'active':'' ?>" href="movimientos.php">Movimientos</a></li>
      </ul>
      <span class="navbar-text text-white me-3"><?= e($_SESSION['usuario_nombre'] ?? 'Usuario') ?></span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Cerrar sesión</a>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php mostrar_flash(); ?>
