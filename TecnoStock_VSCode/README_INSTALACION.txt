TECNOSTOCK - MVP DE INVENTARIO PHP + MYSQL

REQUISITOS
- XAMPP (Apache, PHP 8.1+ y MySQL/MariaDB).
- Navegador web.
- Editor como Visual Studio Code.
- Conexión a Internet para cargar Bootstrap 5.3.3 desde CDN (si no hay Internet, descarga Bootstrap localmente y cambia los enlaces).

INSTALACIÓN
1. Descomprime tecnostock_completo.zip.
2. Copia la carpeta tecnostock_completo a C:\xampp\htdocs\
   (puedes renombrarla a tecnostock; si lo haces, entra por /tecnostock/).
3. Abre XAMPP y activa Apache y MySQL.
4. Entra a http://localhost/phpmyadmin
5. Selecciona Importar y carga database.sql. El archivo crea las tablas y agrega categorías, 10 productos de ejemplo y movimientos iniciales. Si ya habías importado la versión anterior, vuelve a importar este archivo actualizado: usa INSERT IGNORE para no duplicar los códigos/categorías ni borrar tus registros existentes.
6. Abre config.php y confirma host, base, usuario y contraseña:
   localhost / tecnostock / root / (vacía por defecto en XAMPP).
7. Abre http://localhost/tecnostock_completo/
8. Selecciona “Regístrate aquí” y crea tu propia cuenta. Al entrar verás el catálogo de demostración porque los productos son compartidos por todas las cuentas.

CUENTA DE DEMOSTRACIÓN OPCIONAL
- Correo: demo@tecnostock.local
- Contraseña: Demo1234!
- Esta cuenta solo sirve para probar el sistema; puedes usar tu propio registro.

FLUJO DE USO
1. Crear cuenta / iniciar sesión.
2. Crear categorías (hay cuatro categorías iniciales).
3. Crear productos. El código debe ser único. El stock inicial mayor que cero queda registrado como movimiento ENTRADA “Stock inicial”.
4. Consultar y buscar productos por nombre, código o categoría.
5. Editar datos del producto. Para modificar stock, usar movimientos, no editar directamente.
6. Desactivar productos desde la lista. No se eliminan físicamente.
7. Registrar entradas y salidas. El sistema actualiza stock en una transacción y bloquea la fila para evitar salidas concurrentes inconsistentes.
8. Revisar alertas de stock bajo en el panel y listado de productos.

ARCHIVOS PRINCIPALES
- database.sql: base relacional con usuarios, categorías, productos y movimientos; PK, FK, código único, índices y restricciones.
- config.php: conexión MySQL con PDO.
- includes/bootstrap.php: sesión, escape HTML, CSRF, autenticación y mensajes.
- registro.php / login.php / logout.php: autenticación.
- dashboard.php: resumen y alertas.
- categorias.php: crear y activar/desactivar categorías.
- productos.php / producto_form.php / producto_estado.php: listado, búsqueda, alta, edición y desactivación.
- movimiento_nuevo.php / movimientos.php: entradas, salidas e historial.
- assets/validaciones.js: validación del navegador.
- assets/styles.css: estilos propios.

NOTAS
- Las contraseñas se almacenan con password_hash y se verifican con password_verify.
- Las consultas usan PDO y parámetros preparados.
- Las salidas no pueden superar el stock disponible.
- Los movimientos registran fecha, tipo, cantidad, producto y usuario.
- Los productos con movimientos no se borran físicamente: se desactivan.
- Las reglas se validan también en PHP; JavaScript solo mejora la experiencia.
- Bootstrap se carga desde CDN.
- Este es un MVP académico: antes de publicar en Internet, agrega HTTPS, política de roles/permisos, límites de intentos de login, respaldos y configuración segura del servidor.

DATOS PRECARGADOS
- Stock bajo: parlante Bluetooth, teclado mecánico y adaptador HDMI a VGA.
- Stock normal y alto: audífonos, mouse, mouse pad, cable USB-C, cargador y soporte de notebook.
- Hay movimientos de entrada y salida asociados al usuario de demostración para que el historial no aparezca vacío.
- Los productos y movimientos se guardan en MySQL; cerrar sesión no los elimina.
