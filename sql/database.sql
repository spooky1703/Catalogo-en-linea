-- Script para crear la base de datos de la farmacia
-- Ejecutar este script en MySQL/MariaDB

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS farmacia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE farmacia_db;

-- Tabla de medicamentos
CREATE TABLE IF NOT EXISTS medicamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    descripcion TEXT,
    stock INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_precio (precio)
);

-- Tabla de usuarios (opcional - para futuras expansiones)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') DEFAULT 'usuario',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar usuario administrador por defecto
-- Contraseña: admin123 (hasheada con password_hash())
INSERT INTO usuarios (username, password, rol) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Datos de ejemplo para medicamentos
INSERT INTO medicamentos (nombre, precio, descripcion, stock) VALUES
('Paracetamol 500mg', 25.50, 'Analgésico y antipirético', 100),
('Ibuprofeno 400mg', 35.75, 'Antiinflamatorio no esteroideo', 80),
('Amoxicilina 500mg', 65.00, 'Antibiótico de amplio espectro', 50),
('Loratadina 10mg', 28.90, 'Antihistamínico para alergias', 75),
('Omeprazol 20mg', 42.30, 'Inhibidor de la bomba de protones', 60),
('Salbutamol 100mcg', 85.20, 'Broncodilatador para asma', 40),
('Metformina 850mg', 38.45, 'Antidiabético oral', 90),
('Atorvastatina 20mg', 55.80, 'Reductor de colesterol', 70),
('Losartán 50mg', 48.15, 'Antihipertensivo', 85),
('Clonazepam 2mg', 72.60, 'Ansiolítico y anticonvulsivo', 30);

-- Crear índices adicionales para optimizar búsquedas
CREATE FULLTEXT INDEX idx_fulltext_nombre ON medicamentos(nombre, descripcion);