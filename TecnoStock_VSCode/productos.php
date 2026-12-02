<?php
require_once __DIR__ . '/includes/bootstrap.php';
requiere_login();
$busqueda=trim((string)($_GET['q']??''));
$stockFiltro=$_GET['stock']??'';
$sql="SELECT p.*,c.nombre AS categoria FROM productos p JOIN categorias c ON c.id_categoria=p.id_categoria WHERE 1=1";
$params=[];
if($busqueda!==''){
 $sql.=" AND (p.nombre LIKE ? OR p.codigo LIKE ? OR c.nombre LIKE ?)";
 $like='%'.$busqueda.'%'; array_push($params,$like,$like,$like);
}
if($stockFiltro==='bajo') $sql.=" AND p.estado='ACTIVO' AND p.stock_actual < p.stock_minimo";
if($stockFiltro!=='bajo' && ($_GET['estado']??'')!=='todos') $sql.=" AND p.estado='ACTIVO'";
$sql.=" ORDER BY p.nombre";
$q=$pdo->prepare($sql);$q->execute($params);$productos=$q->fetchAll();
$tituloPagina='Productos';
require __DIR__.'/includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h1 class="page-title h2 mb-1">Productos</h1><p class="text-secondary mb-0">Consulta y administra el catálogo.</p></div><a class="btn btn-primary" href="producto_form.php">+ Nuevo producto</a></div>
<div class="card p-3">
<form class="row g-2 mb-3" method="get"><div class="col-md-7"><input class="form-control" name="q" value="<?=e($busqueda)?>" placeholder="Buscar por nombre, código o categoría"></div><div class="col-md-3"><select class="form-select" name="stock"><option value="">Todos los productos</option><option value="bajo" <?=$stockFiltro==='bajo'?'selected':''?>>Solo stock bajo</option></select></div><div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Buscar</button></div></form>
<div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($productos as $p): $bajo=(int)$p['stock_actual']<(int)$p['stock_minimo']; ?>
<tr class="<?=$bajo && $p['estado']==='ACTIVO'?'low-stock':''?>"><td><?=e($p['codigo'])?></td><td><strong><?=e($p['nombre'])?></strong><div class="small text-secondary"><?=e($p['descripcion'])?></div></td><td><?=e($p['categoria'])?></td><td>$<?=number_format((float)$p['precio'],0,',','.')?></td><td><?= (int)$p['stock_actual']?> <small class="text-secondary">/ mín. <?= (int)$p['stock_minimo']?></small><?php if($bajo && $p['estado']==='ACTIVO'): ?><div><span class="badge text-bg-danger">Stock bajo</span></div><?php endif;?></td><td><span class="badge text-bg-<?=$p['estado']==='ACTIVO'?'success':'secondary'?>"><?=e($p['estado'])?></span></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="producto_form.php?id=<?=(int)$p['id_producto']?>">Editar</a>
<?php if($p['estado']==='ACTIVO'): ?><form class="action-inline" method="post" action="producto_estado.php" onsubmit="return confirm('¿Desactivar este producto?');"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id_producto" value="<?=(int)$p['id_producto']?>"><button class="btn btn-sm btn-outline-danger">Desactivar</button></form><?php endif;?></td></tr>
<?php endforeach;?>
<?php if(!$productos): ?><tr><td colspan="7" class="text-center text-secondary py-4">No se encontraron productos.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
