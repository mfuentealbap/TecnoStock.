<?php
require_once __DIR__ . '/includes/bootstrap.php';
requiere_login();
$errores=[];
$tipo=$_POST['tipo']??'ENTRADA';
$idProducto=(int)($_POST['id_producto']??0);
$cantidadTexto=(string)($_POST['cantidad']??'');
$observacion=trim((string)($_POST['observacion']??''));
$productos=$pdo->query("SELECT id_producto,codigo,nombre,stock_actual FROM productos WHERE estado='ACTIVO' ORDER BY nombre")->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST'){
 verificar_csrf();
 $tipo=(string)($_POST['tipo']??'');
 $cantidad=filter_var($_POST['cantidad']??null,FILTER_VALIDATE_INT);
 if(!in_array($tipo,['ENTRADA','SALIDA'],true))$errores[]='Selecciona entrada o salida.';
 if($cantidad===false||$cantidad<=0)$errores[]='La cantidad debe ser un entero mayor que cero.';
 if($idProducto<=0)$errores[]='Selecciona un producto.';
 if(mb_strlen($observacion)>255)$errores[]='La observación no puede superar 255 caracteres.';
 if(!$errores){
  try{
   $pdo->beginTransaction();
   $q=$pdo->prepare("SELECT stock_actual,estado FROM productos WHERE id_producto=? FOR UPDATE");
   $q->execute([$idProducto]);$p=$q->fetch();
   if(!$p||$p['estado']!=='ACTIVO')throw new RuntimeException('El producto no existe o está inactivo.');
   $stock=(int)$p['stock_actual'];
   if($tipo==='SALIDA' && $cantidad>$stock)throw new RuntimeException('Stock insuficiente: no puedes dejar existencias bajo cero.');
   $nuevoStock=$tipo==='ENTRADA'?$stock+$cantidad:$stock-$cantidad;
   $up=$pdo->prepare('UPDATE productos SET stock_actual=? WHERE id_producto=?');$up->execute([$nuevoStock,$idProducto]);
   $ins=$pdo->prepare('INSERT INTO movimientos(tipo,cantidad,observacion,id_producto,id_usuario) VALUES(?,?,?,?,?)');
   $ins->execute([$tipo,$cantidad,$observacion?:null,$idProducto,$_SESSION['usuario_id']]);
   $pdo->commit();
   flash('success','Movimiento registrado y stock actualizado correctamente.');
   redirigir('movimientos.php');
  }catch(RuntimeException $e){
   if($pdo->inTransaction())$pdo->rollBack();
   $errores[]=$e->getMessage();
  }catch(Throwable $e){
   if($pdo->inTransaction())$pdo->rollBack();
   throw $e;
  }
 }
}
$tituloPagina='Nuevo movimiento';
require __DIR__.'/includes/header.php';
?>
<div class="mb-3"><a href="movimientos.php">← Volver a movimientos</a></div>
<div class="card p-4 mx-auto" style="max-width:700px"><h1 class="page-title h3">Registrar entrada o salida</h1><p class="text-secondary">El stock se actualiza automáticamente al guardar.</p>
<?php if($errores):?><div class="alert alert-danger"><?php foreach($errores as $er):?><div><?=e($er)?></div><?php endforeach;?></div><?php endif;?>
<form method="post" data-validate novalidate><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="mb-3"><label class="form-label">Producto</label><select class="form-select" name="id_producto" required><option value="">Seleccionar...</option><?php foreach($productos as $p):?><option value="<?=(int)$p['id_producto']?>" <?=(string)$idProducto===(string)$p['id_producto']?'selected':''?>><?=e($p['codigo'].' - '.$p['nombre'].' (stock: '.$p['stock_actual'].')')?></option><?php endforeach;?></select></div>
<div class="row g-3"><div class="col-md-6"><label class="form-label">Tipo</label><select class="form-select" name="tipo" required><option value="ENTRADA" <?=$tipo==='ENTRADA'?'selected':''?>>Entrada</option><option value="SALIDA" <?=$tipo==='SALIDA'?'selected':''?>>Salida</option></select></div>
<div class="col-md-6"><label class="form-label">Cantidad</label><input class="form-control" type="number" name="cantidad" min="1" step="1" value="<?=e($cantidadTexto)?>" required></div></div>
<div class="mt-3"><label class="form-label">Observación (opcional)</label><textarea class="form-control" name="observacion" maxlength="255" rows="3"><?=e($observacion)?></textarea></div>
<div class="mt-4"><button class="btn btn-primary">Registrar movimiento</button></div></form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
