-- ============================================================
-- 5. Diseño de la base de datos
-- Proyecto: Monitor de Gases IoT
-- Motor: MySQL / MariaDB (XAMPP, puerto 3307)
-- ============================================================

CREATE DATABASE IF NOT EXISTS gestion_datos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_datos;

-- Tabla principal: registros del formulario (hogar + lectura + fecha)
-- Campos requeridos por el proyecto:
--   Dirección | Teléfono | Nombres habitantes | Lectura sensor | Fecha/hora
CREATE TABLE IF NOT EXISTS hogares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    direccion VARCHAR(150) NOT NULL COMMENT 'Dirección del hogar',
    telefono VARCHAR(20) NOT NULL COMMENT 'Teléfono de contacto',
    correo_familiar VARCHAR(100) NOT NULL DEFAULT '' COMMENT 'Correo del familiar (alertas)',
    hab1_nombre VARCHAR(60) NOT NULL COMMENT 'Nombres habitante 1',
    hab1_apellido VARCHAR(60) NOT NULL COMMENT 'Apellidos habitante 1',
    hab2_nombre VARCHAR(60) NOT NULL COMMENT 'Nombres habitante 2',
    hab2_apellido VARCHAR(60) NOT NULL COMMENT 'Apellidos habitante 2',
    lectura_co2 FLOAT NOT NULL COMMENT 'Lectura del sensor (ppm)',
    estado VARCHAR(30) NOT NULL COMMENT 'Seguro | Precaución | Peligro',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha y hora del registro'
);

-- Tabla complementaria: histórico de lecturas del ESP32 / simulador
CREATE TABLE IF NOT EXISTS lecturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    valor_gas FLOAT NOT NULL COMMENT 'Lectura del sensor (ppm)',
    estado VARCHAR(30) NOT NULL COMMENT 'Seguro | Precaución | Peligro',
    fecha_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha y hora del registro'
);
