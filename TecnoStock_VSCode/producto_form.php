<?php
require_once __DIR__ . '/includes/bootstrap.php';
requiere_login();
$id=(int)($_GET['id']??0);
$producto=['codigo'=>'','nombre'=>'','descripcion'=>'','precio'=>'0','stock_actual'=>'0','stock_minimo'=>'0','id_categoria'=>'','estado'=>'ACTIVO'];
$errores=[];
$esEdicion=$id>0;
if($esEdicion){
 $q=$pdo->prepare('SELECT * FROM productos WHERE id_producto=?');$q->execute([$id]);$encontrado=$q->fetch();
 if(!$encontrado){flash('danger','Producto no encontrado.');redirigir('productos.php');}
 $producto=$encontrado;
}
$categorias=$pdo->query("SELECT id_categoria,nombre FROM categorias WHERE estado='ACTIVA' ORDER BY nombre")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verificar_csrf();
 $producto['codigo']=strtoupper(trim((string)($_POST['codigo']??'')));
 $producto['nombre']=trim((string)($_POST['nombre']??''));
 $producto['descripcion']=trim((string)($_POST['descripcion']??''));
 $precio=filter_var($_POST['precio']??null,FILTER_VALIDATE_FLOAT);
 $stock=filter_var($_POST['stock_actual']??null,FILTER_VALIDATE_INT);
 $minimo=filter_var($_POST['stock_minimo']??null,FILTER_VALIDATE_INT);
 $categoria=(int)($_POST['id_categoria']??0);
 if($producto['codigo']===''||mb_strlen($producto['codigo'])>40)$errores[]='El código es obligatorio (máximo 40 caracteres).';
 if($producto['nombre']===''||mb_strlen($producto['nombre'])>120)$errores[]='El nombre es obligatorio (máximo 120 caracteres).';
 if($precio===false||$precio<0)$errores[]='El precio debe ser un número igual o mayor que cero.';
 if($minimo===false||$minimo<0)$errores[]='El stock mínimo debe ser un entero igual o mayor que cero.';
 if(!$esEdicion && ($stock===false||$stock<0))$errores[]='El stock inicial debe ser un entero igual o mayor que cero.';
 if($esEdicion && ($stock===false||$stock<0))$errores[]='El stock debe ser un entero igual o mayor que cero.';
 $q=$pdo->prepare("SELECT id_categoria FROM categorias WHERE id_categoria=? AND estado='ACTIVA'");$q->execute([$categoria]);
 if(!$q->fetch())$errores[]='Selecciona una categoría activa.';
 $producto['precio']=(string)($_POST['precio']??'');
 $producto['stock_actual']=(string)($_POST['stock_actual']??'');
 $producto['stock_minimo']=(string)($_POST['stock_minimo']??'');
 $producto['id_categoria']=(string)$categoria;
 if(!$errores){
  try{
   if($esEdicion){
    $q=$pdo->prepare('UPDATE productos SET codigo=?,nombre=?,descripcion=?,precio=?,stock_minimo=?,id_categoria=? WHERE id_producto=?');
    $q->execute([$producto['codigo'],$producto['nombre'],$producto['descripcion']?:null,$precio,$minimo,$categoria,$id]);
    flash('success','Producto actualizado. Para modificar existencias utiliza Entradas y salidas.');
   }else{
    $pdo->beginTransaction();
    $q=$pdo->prepare('INSERT INTO productos(codigo,nombre,descripcion,precio,stock_actual,stock_minimo,id_categoria) VALUES(?,?,?,?,0,?,?)');
    $q->execute([$producto['codigo'],$producto['nombre'],$producto['descripcion']?:null,$precio,$minimo,$categoria]);
    $nuevoId=(int)$pdo->lastInsertId();
    if($stock>0){
      $q=$pdo->prepare("UPDATE productos SET stock_actual=? WHERE id_producto=?");$q->execute([$stock,$nuevoId]);
      $q=$pdo->prepare("INSERT INTO movimientos(tipo,cantidad,observacion,id_producto,id_usuario) VALUES('ENTRADA',?,'Stock inicial',?,?)");
      $q->execute([$stock,$nuevoId,$_SESSION['usuario_id']]);
    }
    $pdo->commit();
    flash('success','Producto creado correctamente.');
   }
   redirigir('productos.php');
  }catch(PDOException $e){
   if($pdo->inTransaction())$pdo->rollBack();
   if($e->getCode()==='23000')$errores[]='El código ya existe o la categoría no es válida.';
   else throw $e;
  }
 }
}
$tituloPagina=$esEdicion?'Editar producto':'Nuevo producto';
require __DIR__.'/includes/header.php';
?>
<div class="mb-3"><a href="productos.php">← Volver a productos</a></div>
<div class="card p-4 mx-auto" style="max-width:800px"><h1 class="page-title h3"><?=e($tituloPagina)?></h1><p class="text-secondary">Completa los datos del producto.</p>
<?php if($errores): ?><div class="alert alert-danger"><?php foreach($errores as $er):?><div><?=e($er)?></div><?php endforeach;?></div><?php endif;?>
<form method="post" data-validate novalidate><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Código único</label><input class="form-control" name="codigo" maxlength="40" value="<?=e($producto['codigo'])?>" required></div>
<div class="col-md-8"><label class="form-label">Nombre</label><input class="form-control" name="nombre" maxlength="120" value="<?=e($producto['nombre'])?>" required></div>
<div class="col-12"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion" rows="2"><?=e($producto['descripcion'])?></textarea></div>
<div class="col-md-4"><label class="form-label">Categoría</label><select class="form-select" name="id_categoria" required><option value="">Seleccionar...</option><?php foreach($categorias as $c):?><option value="<?=(int)$c['id_categoria']?>" <?=(string)$producto['id_categoria']===(string)$c['id_categoria']?'selected':''?>><?=e($c['nombre'])?></option><?php endforeach;?></select></div>
<div class="col-md-4"><label class="form-label">Precio ($)</label><input class="form-control" type="number" name="precio" min="0" step="0.01" value="<?=e((string)$producto['precio'])?>" required></div>
<div class="col-md-4"><label class="form-label">Stock mínimo</label><input class="form-control" type="number" name="stock_minimo" min="0" step="1" value="<?=e((string)$producto['stock_minimo'])?>" required></div>
<div class="col-md-4"><label class="form-label"><?=$esEdicion?'Stock actual (solo lectura)':'Stock inicial'?></label>
<?php if($esEdicion):?><input class="form-control" value="<?=(int)$producto['stock_actual']?>" disabled><div class="form-text">Registra cambios desde Movimientos para conservar el historial.</div><?php else:?><input class="form-control" type="number" name="stock_actual" min="0" step="1" value="<?=e((string)$producto['stock_actual'])?>" required><?php endif;?></div>
</div><div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Guardar</button><a class="btn btn-outline-secondary" href="productos.php">Cancelar</a></div></form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
