CREATE DATABASE IF NOT EXISTS mvc_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mvc_php;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- GUÍA 14, paso 1: ajuste para Borrado Lógico (Soft Delete)
-- (si la tabla ya existe sin la columna, ejecutar solo esta sentencia)
ALTER TABLE usuarios
ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;
