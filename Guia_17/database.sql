CREATE DATABASE IF NOT EXISTS guia17_nm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE guia17_nm;
CREATE TABLE categorias (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL UNIQUE,
 descripcion VARCHAR(255) NULL,
 estado TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;
CREATE TABLE proveedores (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nit VARCHAR(30) NOT NULL UNIQUE,
 razon_social VARCHAR(150) NOT NULL,
 telefono VARCHAR(30) NULL,
 email VARCHAR(120) NULL,
 estado TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE productos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 categoria_id INT UNSIGNED NOT NULL,
 codigo VARCHAR(50) NOT NULL UNIQUE,
 nombre VARCHAR(150) NOT NULL,
 precio DECIMAL(12,2) NOT NULL DEFAULT 0,
 stock INT NOT NULL DEFAULT 0,
 estado TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_producto_categoria FOREIGN KEY(categoria_id)
 REFERENCES categorias(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
CREATE TABLE producto_proveedor (
 producto_id INT UNSIGNED NOT NULL,
 proveedor_id INT UNSIGNED NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(producto_id, proveedor_id),
 CONSTRAINT fk_pp_producto FOREIGN KEY(producto_id) REFERENCES productos(id)
 ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_pp_proveedor FOREIGN KEY(proveedor_id) REFERENCES proveedores(id)
 ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
INSERT INTO categorias(nombre,descripcion) VALUES
('Equipos de cómputo','Computadores y periféricos'),
('Almacenamiento','Discos y memorias'),('Accesorios','Accesorios tecnológicos');
INSERT INTO proveedores(nit,razon_social,telefono,email) VALUES
('900111222-1','Distribuciones del Centro','6015550101','ventas@centro.test'),
('901333444-2','Tecnología y Suministros','6015550102','contacto@suministros.test');
