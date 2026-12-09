CREATE DATABASE IF NOT EXISTS curso_php_mvc
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE curso_php_mvc;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'CLIENTE',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (usuario, email, password, rol) VALUES
('Ana Torres', 'ana@example.com', 'hash-demostrativo-no-utilizable', 'OPERADOR'),
('Carlos Pérez', 'carlos@example.com', 'hash-demostrativo-no-utilizable', 'CLIENTE'),
('María Gómez', 'maria@example.com', 'hash-demostrativo-no-utilizable', 'ADMIN')
ON DUPLICATE KEY UPDATE usuario=VALUES(usuario);
