<?php
require_once __DIR__ . '/includes/bootstrap.php';
requiere_login();
$tipo=$_GET['tipo']??'';
$sql="SELECT m.*,p.codigo,p.nombre AS producto,u.nombre AS usuario FROM movimientos m JOIN productos p ON p.id_producto=m.id_producto JOIN usuarios u ON u.id_usuario=m.id_usuario";
$params=[];
if(in_array($tipo,['ENTRADA','SALIDA'],true)){$sql.=" WHERE m.tipo=?";$params[]=$tipo;}
$sql.=" ORDER BY m.fecha_hora DESC,m.id_movimiento DESC LIMIT 300";
$q=$pdo->prepare($sql);$q->execute($params);$lista=$q->fetchAll();
$tituloPagina='Movimientos';
require __DIR__.'/includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h1 class="page-title h2 mb-1">Movimientos de inventario</h1><p class="text-secondary mb-0">Historial de entradas y salidas de productos.</p></div><a class="btn btn-primary" href="movimiento_nuevo.php">+ Registrar movimiento</a></div>
<div class="card p-3"><form method="get" class="row g-2 mb-3"><div class="col-md-4"><select class="form-select" name="tipo"><option value="">Todos los movimientos</option><option value="ENTRADA" <?=$tipo==='ENTRADA'?'selected':''?>>Entradas</option><option value="SALIDA" <?=$tipo==='SALIDA'?'selected':''?>>Salidas</option></select></div><div class="col-md-2"><button class="btn btn-outline-primary">Filtrar</button></div></form>
<div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Fecha y hora</th><th>Tipo</th><th>Producto</th><th>Cantidad</th><th>Observación</th><th>Responsable</th></tr></thead><tbody>
<?php foreach($lista as $m):?><tr><td><?=e(date('d/m/Y H:i',strtotime($m['fecha_hora'])))?></td><td><span class="badge text-bg-<?=$m['tipo']==='ENTRADA'?'success':'warning'?>"><?=e($m['tipo'])?></span></td><td><?=e($m['codigo'].' - '.$m['producto'])?></td><td><?= (int)$m['cantidad']?></td><td><?=e($m['observacion'])?></td><td><?=e($m['usuario'])?></td></tr><?php endforeach;?>
<?php if(!$lista):?><tr><td colspan="6" class="text-center text-secondary py-4">Todavía no hay movimientos registrados.</td></tr><?php endif;?>
</tbody></table></div><p class="small text-secondary mb-0">Se muestran los últimos 300 movimientos.</p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
