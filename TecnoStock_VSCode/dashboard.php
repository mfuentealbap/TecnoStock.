<?php
require_once __DIR__ . '/includes/bootstrap.php';
requiere_login();

$total = (int)$pdo->query("SELECT COUNT(*) FROM productos WHERE estado='ACTIVO'")->fetchColumn();
$bajo = (int)$pdo->query("SELECT COUNT(*) FROM productos WHERE estado='ACTIVO' AND stock_actual < stock_minimo")->fetchColumn();
$categorias = (int)$pdo->query("SELECT COUNT(*) FROM categorias WHERE estado='ACTIVA'")->fetchColumn();
$movimientos = (int)$pdo->query("SELECT COUNT(*) FROM movimientos")->fetchColumn();
$q = $pdo->query("SELECT p.codigo,p.nombre,p.stock_actual,p.stock_minimo,c.nombre AS categoria
                  FROM productos p JOIN categorias c ON c.id_categoria=p.id_categoria
                  WHERE p.estado='ACTIVO' AND p.stock_actual < p.stock_minimo
                  ORDER BY (p.stock_minimo-p.stock_actual) DESC LIMIT 8");
$alertas = $q->fetchAll();
$tituloPagina = 'Panel principal';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
 <div><p class="text-primary fw-bold small mb-1">RESUMEN GENERAL</p><h1 class="page-title h2 mb-1">Hola, <?= e($_SESSION['usuario_nombre']) ?> 👋</h1><p class="text-secondary mb-0">Controla productos y existencias desde un solo lugar.</p></div>
 <a class="btn btn-primary" href="producto_form.php">+ Nuevo producto</a>
</div>
<div class="row g-3 mb-4">
 <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Productos activos</div><div class="stat-number"><?= $total ?></div></div></div>
 <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Stock bajo</div><div class="stat-number text-danger"><?= $bajo ?></div></div></div>
 <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Categorías activas</div><div class="stat-number"><?= $categorias ?></div></div></div>
 <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Movimientos registrados</div><div class="stat-number"><?= $movimientos ?></div></div></div>
</div>
<div class="card p-3 p-md-4">
 <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">⚠️ Alertas de stock bajo</h2><a href="productos.php?stock=bajo">Ver productos</a></div>
 <?php if (!$alertas): ?><div class="alert alert-success mb-0">No hay productos bajo su stock mínimo.</div>
 <?php else: ?><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Stock actual</th><th>Stock mínimo</th></tr></thead><tbody>
 <?php foreach($alertas as $a): ?><tr class="low-stock"><td><?= e($a['codigo']) ?></td><td><?= e($a['nombre']) ?></td><td><?= e($a['categoria']) ?></td><td><span class="badge text-bg-danger"><?= (int)$a['stock_actual'] ?></span></td><td><?= (int)$a['stock_minimo'] ?></td></tr><?php endforeach; ?>
 </tbody></table></div><?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
