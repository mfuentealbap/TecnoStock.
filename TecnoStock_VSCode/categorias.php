<?php
require_once __DIR__ . '/includes/bootstrap.php';
requiere_login();
$errores = [];
$nombre = '';
$descripcion = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'crear') {
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        if ($nombre === '' || mb_strlen($nombre) > 100) $errores[] = 'El nombre es obligatorio (máximo 100 caracteres).';
        if (!$errores) {
            try {
                $q=$pdo->prepare('INSERT INTO categorias(nombre,descripcion) VALUES(?,?)');
                $q->execute([$nombre,$descripcion ?: null]);
                flash('success','Categoría creada correctamente.');
                redirigir('categorias.php');
            } catch(PDOException $e) {
                if ($e->getCode()==='23000') $errores[]='Ya existe una categoría con ese nombre.';
                else throw $e;
            }
        }
    } elseif ($accion === 'cambiar_estado') {
        $id=(int)($_POST['id_categoria']??0);
        $q=$pdo->prepare("UPDATE categorias SET estado=IF(estado='ACTIVA','INACTIVA','ACTIVA') WHERE id_categoria=?");
        $q->execute([$id]);
        flash('success','Estado de categoría actualizado.');
        redirigir('categorias.php');
    }
}
$lista=$pdo->query('SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.id_categoria=c.id_categoria) AS total_productos FROM categorias c ORDER BY c.nombre')->fetchAll();
$tituloPagina='Categorías';
require __DIR__.'/includes/header.php';
?>
<div class="mb-4"><h1 class="page-title h2">Categorías</h1><p class="text-secondary">Organiza el catálogo de productos.</p></div>
<div class="row g-4">
 <div class="col-lg-4"><div class="card p-4"><h2 class="h5">Nueva categoría</h2>
 <?php if($errores): ?><div class="alert alert-danger"><?php foreach($errores as $er): ?><div><?=e($er)?></div><?php endforeach;?></div><?php endif;?>
 <form method="post" data-validate novalidate><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="accion" value="crear">
 <div class="mb-3"><label class="form-label">Nombre</label><input class="form-control" name="nombre" maxlength="100" value="<?=e($nombre)?>" required></div>
 <div class="mb-3"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion" maxlength="255" rows="3"><?=e($descripcion)?></textarea></div>
 <button class="btn btn-primary">Guardar categoría</button></form></div></div>
 <div class="col-lg-8"><div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Categoría</th><th>Descripción</th><th>Productos</th><th>Estado</th><th></th></tr></thead><tbody>
 <?php foreach($lista as $c): ?><tr><td><?=e($c['nombre'])?></td><td><?=e($c['descripcion'])?></td><td><?= (int)$c['total_productos']?></td><td><span class="badge text-bg-<?=$c['estado']==='ACTIVA'?'success':'secondary'?>"><?=e($c['estado'])?></span></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="accion" value="cambiar_estado"><input type="hidden" name="id_categoria" value="<?=(int)$c['id_categoria']?>"><button class="btn btn-sm btn-outline-secondary"><?=$c['estado']==='ACTIVA'?'Desactivar':'Activar'?></button></form></td></tr><?php endforeach;?>
 <?php if(!$lista): ?><tr><td colspan="5" class="text-center text-secondary">No hay categorías.</td></tr><?php endif;?>
 </tbody></table></div></div></div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
