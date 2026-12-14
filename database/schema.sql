-- ==========================================================
-- TKD MANAGER — Script de Base de Datos MySQL
-- Sistema de Gestión para Academia de Taekwondo
-- Práctica Profesional 3
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `tkd_manager` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tkd_manager`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabla de Usuarios (Profesor / Administrador / Alumno)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `rol` ENUM('admin', 'profesor', 'alumno') NOT NULL DEFAULT 'profesor',
  `id_alumno` INT NULL,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla de Cinturones (Graduaciones oficiales)
CREATE TABLE IF NOT EXISTS `cinturones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(50) NOT NULL,
  `orden` INT NOT NULL UNIQUE,
  `color_hex` VARCHAR(20) NOT NULL DEFAULT '#ffffff',
  `color_texto` VARCHAR(20) NOT NULL DEFAULT '#000000',
  `descripcion` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla de Alumnos
CREATE TABLE IF NOT EXISTS `alumnos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `apellido` VARCHAR(100) NOT NULL,
  `dni` VARCHAR(20) NOT NULL UNIQUE,
  `fecha_nacimiento` DATE NULL,
  `telefono` VARCHAR(30) NULL,
  `email` VARCHAR(150) NULL,
  `direccion` VARCHAR(255) NULL,
  `id_cinturon_actual` INT NOT NULL,
  `fecha_ingreso` DATE NOT NULL,
  `contacto_emergencia` VARCHAR(150) NULL,
  `telefono_emergencia` VARCHAR(30) NULL,
  `observaciones` TEXT NULL,
  `estado` ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_alumno_cinturon` FOREIGN KEY (`id_cinturon_actual`) REFERENCES `cinturones` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla de Historial de Graduaciones (Exámenes y Ascensos)
CREATE TABLE IF NOT EXISTS `historial_cinturones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_alumno` INT NOT NULL,
  `id_cinturon` INT NOT NULL,
  `fecha_graduacion` DATE NOT NULL,
  `observaciones` VARCHAR(255) NULL,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_hist_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_hist_cinturon` FOREIGN KEY (`id_cinturon`) REFERENCES `cinturones` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla de Grupos / Clases
CREATE TABLE IF NOT EXISTS `grupos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `dias_horarios` VARCHAR(200) NOT NULL,
  `descripcion` VARCHAR(255) NULL,
  `estado` ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabla de Inscripciones (Relación Alumno - Grupo N:M)
CREATE TABLE IF NOT EXISTS `inscripciones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_alumno` INT NOT NULL,
  `id_grupo` INT NOT NULL,
  `fecha_inscripcion` DATE NOT NULL,
  `estado` ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
  UNIQUE KEY `uk_alumno_grupo` (`id_alumno`, `id_grupo`),
  CONSTRAINT `fk_insc_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_insc_grupo` FOREIGN KEY (`id_grupo`) REFERENCES `grupos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabla de Asistencias Diarias
CREATE TABLE IF NOT EXISTS `asistencias` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_alumno` INT NOT NULL,
  `id_grupo` INT NOT NULL,
  `fecha` DATE NOT NULL,
  `estado` ENUM('presente', 'ausente', 'justificado') NOT NULL DEFAULT 'presente',
  `observaciones` VARCHAR(255) NULL,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_asistencia_dia` (`id_alumno`, `id_grupo`, `fecha`),
  CONSTRAINT `fk_asist_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_asist_grupo` FOREIGN KEY (`id_grupo`) REFERENCES `grupos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabla de Cuotas y Cobranzas
CREATE TABLE IF NOT EXISTS `cuotas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_alumno` INT NOT NULL,
  `mes` TINYINT NOT NULL,
  `anio` SMALLINT NOT NULL,
  `monto` DECIMAL(10,2) NOT NULL,
  `estado` ENUM('pendiente', 'pagado', 'vencido') NOT NULL DEFAULT 'pendiente',
  `fecha_pago` DATE NULL,
  `metodo_pago` ENUM('efectivo', 'transferencia', 'debito', 'credito', 'otro') NULL,
  `comprobante_nro` VARCHAR(50) NULL,
  `observaciones` VARCHAR(255) NULL,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_cuota_mes` (`id_alumno`, `mes`, `anio`),
  CONSTRAINT `fk_cuota_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabla de Entregas de Planillas
CREATE TABLE IF NOT EXISTS `entregas_planillas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_alumno` INT NOT NULL,
  `tipo` ENUM('examen', 'torneo', 'general') NOT NULL DEFAULT 'examen',
  `fecha_entrega` DATE NOT NULL,
  `creado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_entrega_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Relación Usuario - Alumno
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================================
-- DATOS INICIALES (SEED DATA)
-- ==========================================================

-- 1. Cinturones oficiales
INSERT INTO `cinturones` (`id`, `nombre`, `orden`, `color_hex`, `color_texto`, `descripcion`) VALUES
(1, 'Blanco (10° Gup)', 1, '#f8f9fa', '#1a1a1a', 'Inocencia, inicio del camino'),
(2, 'Blanco Punta Amarilla (9° Gup)', 2, '#fff3bf', '#1a1a1a', 'Primera graduación'),
(3, 'Amarillo (8° Gup)', 3, '#fab005', '#1a1a1a', 'Tierra, donde germina la semilla'),
(4, 'Amarillo Punta Verde (7° Gup)', 4, '#d8f5a2', '#1a1a1a', 'Transición a verde'),
(5, 'Verde (6° Gup)', 5, '#2f9e44', '#ffffff', 'Planta que crece'),
(6, 'Verde Punta Azul (5° Gup)', 6, '#66d9e8', '#1a1a1a', 'Transición a azul'),
(7, 'Azul (4° Gup)', 7, '#1971c2', '#ffffff', 'Cielo, hacia donde apunta el árbol'),
(8, 'Azul Punta Roja (3° Gup)', 8, '#ff8787', '#ffffff', 'Transición a rojo'),
(9, 'Rojo (2° Gup)', 9, '#e03131', '#ffffff', 'Peligro, precaución y control'),
(10, 'Rojo Punta Negra (1° Gup)', 10, '#495057', '#ffffff', 'Previo a cinturón negro'),
(11, 'Negro (1° Dan)', 11, '#1a1a1a', '#ffffff', 'Madurez, inicio de la maestría')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`);

-- 2. Usuario Administrador (Email: admin@tkdmanager.com | Clave: admin123)
INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_hash`, `rol`) VALUES
(1, 'Profesor Administrador', 'admin@tkdmanager.com', '$2y$12$Vp3WblpF/L6pHyWpxmgjv./Ll0f4XwjAwd47W6fdlln1eX.lOrKm.', 'admin')
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`), `password_hash` = VALUES(`password_hash`);

-- 3. Grupos de Ejemplo
INSERT INTO `grupos` (`id`, `nombre`, `dias_horarios`, `descripcion`, `estado`) VALUES
(1, 'Infantiles (4 a 8 años)', 'Lunes y Miércoles 18:00 a 19:00 hs', 'Iniciación al Taekwondo y psicomotricidad', 'activo'),
(2, 'Juveniles (9 a 14 años)', 'Martes y Jueves 18:30 a 19:30 hs', 'Desarrollo técnico, formas y combate deportivo', 'activo'),
(3, 'Adultos y Competición', 'Lunes, Miércoles y Viernes 20:00 a 21:30 hs', 'Entrenamiento intensivo, defensa personal y cinturones avanzados', 'activo')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`);

-- 4. Alumnos de Ejemplo
INSERT INTO `alumnos` (`id`, `nombre`, `apellido`, `dni`, `fecha_nacimiento`, `telefono`, `email`, `direccion`, `id_cinturon_actual`, `fecha_ingreso`, `contacto_emergencia`, `telefono_emergencia`, `observaciones`, `estado`) VALUES
(1, 'Mateo', 'Fernández', '44123456', '2008-04-15', '11-3456-7890', 'mateo.tkd@example.com', 'Av. Rivadavia 4520, CABA', 7, '2022-03-10', 'Laura (Madre)', '11-9876-5432', 'Ninguna', 'activo'),
(2, 'Sofía', 'Gómez', '46789012', '2012-09-22', '11-4567-8901', 'sofia.g@example.com', 'Calle Belgrano 1234, CABA', 3, '2023-04-05', 'Martín (Padre)', '11-8765-4321', 'Asma leve, lleva inhalador', 'activo'),
(3, 'Joaquín', 'López', '48345678', '2016-11-03', '11-5678-9012', NULL, 'San Martín 890, CABA', 2, '2024-02-15', 'Carolina (Madre)', '11-7654-3210', 'Ninguna', 'activo'),
(4, 'Camila', 'Rodríguez', '41234567', '2000-06-18', '11-6789-0123', 'camila.r@example.com', 'Corrientes 3200, CABA', 11, '2018-03-01', 'Esteban (Pareja)', '11-6543-2109', 'Alergia a la penicilina', 'activo'),
(5, 'Lucas', 'Martínez', '45890123', '2010-01-30', '11-7890-1234', 'lucas.m@example.com', 'Mitre 540, CABA', 5, '2023-08-10', 'Mariana (Madre)', '11-5432-1098', 'Ninguna', 'activo')
ON DUPLICATE KEY UPDATE `dni` = VALUES(`dni`);

-- 5. Inscripciones de Ejemplo
INSERT INTO `inscripciones` (`id_alumno`, `id_grupo`, `fecha_inscripcion`, `estado`) VALUES
(1, 2, '2022-03-10', 'activo'),
(2, 2, '2023-04-05', 'activo'),
(3, 1, '2024-02-15', 'activo'),
(4, 3, '2018-03-01', 'activo'),
(5, 2, '2023-08-10', 'activo'),
(1, 3, '2023-01-10', 'activo')
ON DUPLICATE KEY UPDATE `estado` = VALUES(`estado`);

-- 6. Historial de Cinturones de Ejemplo
INSERT INTO `historial_cinturones` (`id_alumno`, `id_cinturon`, `fecha_graduacion`, `observaciones`) VALUES
(1, 1, '2022-03-10', 'Ingreso como Cinturón Blanco'),
(1, 3, '2022-08-20', 'Examen de mitad de año - Aprobado'),
(1, 5, '2023-04-15', 'Examen nacional - Muy buena técnica'),
(1, 7, '2023-11-25', 'Graduación a Cinturón Azul'),
(2, 1, '2023-04-05', 'Ingreso como Cinturón Blanco'),
(2, 2, '2023-09-10', 'Primer ascenso'),
(2, 3, '2024-03-18', 'Graduación a Cinturón Amarillo'),
(4, 1, '2018-03-01', 'Ingreso'),
(4, 11, '2023-12-10', 'Examen de Maestría para 1° Dan')
ON DUPLICATE KEY UPDATE `observaciones` = VALUES(`observaciones`);

-- 7. Cuotas de Ejemplo (Mes actual)
INSERT INTO `cuotas` (`id_alumno`, `mes`, `anio`, `monto`, `estado`, `fecha_pago`, `metodo_pago`, `comprobante_nro`) VALUES
(1, MONTH(CURRENT_DATE()), YEAR(CURRENT_DATE()), 15000.00, 'pagado', CURRENT_DATE(), 'transferencia', 'TRF-98234'),
(2, MONTH(CURRENT_DATE()), YEAR(CURRENT_DATE()), 15000.00, 'pagado', CURRENT_DATE(), 'efectivo', 'REC-0012'),
(3, MONTH(CURRENT_DATE()), YEAR(CURRENT_DATE()), 15000.00, 'pendiente', NULL, NULL, NULL),
(4, MONTH(CURRENT_DATE()), YEAR(CURRENT_DATE()), 15000.00, 'pagado', CURRENT_DATE(), 'transferencia', 'TRF-10492'),
(5, MONTH(CURRENT_DATE()), YEAR(CURRENT_DATE()), 15000.00, 'pendiente', NULL, NULL, NULL)
ON DUPLICATE KEY UPDATE `monto` = VALUES(`monto`);
