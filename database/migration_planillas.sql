-- ==========================================================
-- TKD MANAGER — Tabla de Entregas de Planillas
-- Registro de planillas de examen/torneo entregadas a alumnos
-- ==========================================================

CREATE TABLE IF NOT EXISTS `entregas_planillas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_alumno` INT NOT NULL,
  `tipo` ENUM('examen', 'torneo') NOT NULL,
  `fecha_entrega` DATE NOT NULL,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_alumno_tipo_fecha` (`id_alumno`, `tipo`, `fecha_entrega`),
  CONSTRAINT `fk_entrega_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
