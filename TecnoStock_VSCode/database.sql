CREATE DATABASE IF NOT EXISTS tecnostock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tecnostock;

CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(190) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL,
  estado ENUM('ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO',
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias (
  id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  descripcion VARCHAR(255) NULL,
  estado ENUM('ACTIVA','INACTIVA') NOT NULL DEFAULT 'ACTIVA',
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS productos (
  id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(40) NOT NULL UNIQUE,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT NULL,
  precio DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  stock_actual INT UNSIGNED NOT NULL DEFAULT 0,
  stock_minimo INT UNSIGNED NOT NULL DEFAULT 0,
  estado ENUM('ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO',
  id_categoria INT UNSIGNED NOT NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_producto_categoria FOREIGN KEY (id_categoria)
    REFERENCES categorias(id_categoria) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_producto_precio CHECK (precio >= 0),
  CONSTRAINT chk_producto_stock_minimo CHECK (stock_minimo >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movimientos (
  id_movimiento BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  fecha_hora TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  tipo ENUM('ENTRADA','SALIDA') NOT NULL,
  cantidad INT UNSIGNED NOT NULL,
  observacion VARCHAR(255) NULL,
  id_producto INT UNSIGNED NOT NULL,
  id_usuario INT UNSIGNED NOT NULL,
  CONSTRAINT fk_movimiento_producto FOREIGN KEY (id_producto)
    REFERENCES productos(id_producto) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_movimiento_usuario FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_movimiento_cantidad CHECK (cantidad > 0),
  INDEX idx_movimiento_fecha (fecha_hora),
  INDEX idx_movimiento_producto (id_producto)
) ENGINE=InnoDB;

-- Categorías de demostración: se insertan solo si todavía no existen.
INSERT IGNORE INTO categorias (nombre, descripcion) VALUES
('Audio', 'Parlantes, audífonos y equipos de sonido'),
('Periféricos', 'Teclados, mouse y accesorios para computador'),
('Cables y conectividad', 'Cables, adaptadores, hubs y conectividad'),
('Cargadores y energía', 'Cargadores, adaptadores de corriente y energía'),
('Accesorios', 'Soportes, fundas y accesorios tecnológicos');

-- Usuario técnico para asociar los movimientos de demostración.
-- Acceso opcional: demo@tecnostock.local / Demo1234!
INSERT IGNORE INTO usuarios (nombre, correo, clave, estado) VALUES
('Usuario de demostración', 'demo@tecnostock.local', '$2y$12$Z3JxVLM4NpDX1N8uXwA4I.2s6OkUwHcB40wu49eNDy8iKJVXGMUcK', 'ACTIVO');
SET @usuario_demo = (SELECT id_usuario FROM usuarios WHERE correo='demo@tecnostock.local' LIMIT 1);

-- Catálogo inicial compartido por todas las cuentas registradas.
-- Stock bajo: por debajo del mínimo. Stock normal: entre mínimo y alto. Stock alto: abundante.
INSERT IGNORE INTO productos (codigo,nombre,descripcion,precio,stock_actual,stock_minimo,id_categoria) VALUES
('AUD-001','Parlante Bluetooth portátil','Parlante inalámbrico compacto con batería recargable.',24990,4,8,(SELECT id_categoria FROM categorias WHERE nombre='Audio')),
('AUD-002','Audífonos Bluetooth','Audífonos inalámbricos con micrófono integrado.',19990,18,5,(SELECT id_categoria FROM categorias WHERE nombre='Audio')),
('AUD-003','Parlante USB para escritorio','Par de parlantes estéreo para computador.',14990,72,10,(SELECT id_categoria FROM categorias WHERE nombre='Audio')),
('PER-001','Teclado mecánico RGB','Teclado USB con iluminación RGB.',32990,3,6,(SELECT id_categoria FROM categorias WHERE nombre='Periféricos')),
('PER-002','Mouse inalámbrico','Mouse óptico inalámbrico con receptor USB.',8990,24,8,(SELECT id_categoria FROM categorias WHERE nombre='Periféricos')),
('PER-003','Mouse pad gamer XL','Superficie extendida antideslizante.',6990,96,15,(SELECT id_categoria FROM categorias WHERE nombre='Periféricos')),
('CAB-001','Cable USB-C 1 metro','Cable de carga y transferencia de datos.',4990,42,10,(SELECT id_categoria FROM categorias WHERE nombre='Cables y conectividad')),
('CAB-002','Adaptador HDMI a VGA','Adaptador de video para monitores y proyectores.',8990,2,5,(SELECT id_categoria FROM categorias WHERE nombre='Cables y conectividad')),
('ENE-001','Cargador rápido USB-C 30W','Cargador de pared con carga rápida.',17990,31,8,(SELECT id_categoria FROM categorias WHERE nombre='Cargadores y energía')),
('ACC-001','Soporte ajustable para notebook','Soporte plegable y ajustable para computador portátil.',15990,58,12,(SELECT id_categoria FROM categorias WHERE nombre='Accesorios'));

-- Historial de demostración. Se registra una entrada inicial y una salida para
-- que el saldo de los ejemplos coincida con el stock actual mostrado arriba.
INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'ENTRADA',8,'Carga inicial de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='AUD-001' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Carga inicial de demostración');
INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'SALIDA',4,'Venta de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='AUD-001' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Venta de demostración');

INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'ENTRADA',10,'Carga inicial de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='PER-001' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Carga inicial de demostración');
INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'SALIDA',7,'Ventas de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='PER-001' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Ventas de demostración');

INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'ENTRADA',30,'Reposición de inventario de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='AUD-002' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Reposición de inventario de demostración');
INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'SALIDA',12,'Ventas de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='AUD-002' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Ventas de demostración');

INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'ENTRADA',100,'Carga inicial de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='PER-003' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Carga inicial de demostración');
INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'SALIDA',4,'Ventas de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='PER-003' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Ventas de demostración');

INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'ENTRADA',10,'Carga inicial de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='CAB-002' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Carga inicial de demostración');
INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'SALIDA',8,'Ventas de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='CAB-002' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Ventas de demostración');

INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'ENTRADA',40,'Reposición de inventario de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='ENE-001' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Reposición de inventario de demostración');
INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario)
SELECT 'SALIDA',9,'Ventas de demostración',p.id_producto,@usuario_demo FROM productos p
WHERE p.codigo='ENE-001' AND NOT EXISTS (SELECT 1 FROM movimientos m WHERE m.id_producto=p.id_producto AND m.observacion='Ventas de demostración');
