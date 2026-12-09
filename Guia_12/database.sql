CREATE DATABASE IF NOT EXISTS curso_php_mvc
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE curso_php_mvc;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('ADMIN','OPERADOR','CLIENTE') NOT NULL DEFAULT 'CLIENTE',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hash de demostración generado para la contraseña PasswordDemo2026!
INSERT INTO usuarios (usuario, email, password, rol)
VALUES ('Administrador Demo', 'admin@demo.com',
        '$2y$12$mipe2TX3RWNVwzI5YQ0T.OzAu1yOiI5SvOlbg5bDpIPVMIH1x2ime', 'ADMIN')
ON DUPLICATE KEY UPDATE usuario=VALUES(usuario), rol=VALUES(rol);
