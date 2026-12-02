<?php
require_once __DIR__ . '/includes/bootstrap.php';
requiere_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Método no permitido.');}
verificar_csrf();
$id=(int)($_POST['id_producto']??0);
$q=$pdo->prepare("UPDATE productos SET estado='INACTIVO' WHERE id_producto=? AND estado='ACTIVO'");
$q->execute([$id]);
flash($q->rowCount()?'success':'danger',$q->rowCount()?'Producto desactivado.':'No se pudo desactivar el producto.');
redirigir('productos.php');
