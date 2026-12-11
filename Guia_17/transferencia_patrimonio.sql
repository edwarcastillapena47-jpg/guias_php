-- Adaptación al Sistema de Control de Acceso y Seguridad Patrimonial.
-- Ajustar nombres/tipos si las tablas reales usan otros campos.
CREATE TABLE bien_responsable (
 bien_id INT UNSIGNED NOT NULL,
 funcionario_id INT UNSIGNED NOT NULL,
 fecha_asignacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 fecha_devolucion DATETIME NULL,
 observaciones VARCHAR(500) NULL,
 PRIMARY KEY(bien_id,funcionario_id,fecha_asignacion),
 INDEX idx_br_funcionario(funcionario_id),
 INDEX idx_br_bien_activo(bien_id,fecha_devolucion),
 CONSTRAINT fk_br_bien FOREIGN KEY(bien_id) REFERENCES bienes(id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_br_funcionario FOREIGN KEY(funcionario_id) REFERENCES funcionarios(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
