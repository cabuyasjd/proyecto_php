-- Script para crear la base de datos y tabla de productos
-- Ejecutar en MySQL

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS cabuyasjd;

-- Seleccionar la base de datos
USE cabuyasjd;

-- Crear la tabla products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Identificador único del producto',
    name VARCHAR(100) NOT NULL COMMENT 'Nombre del producto',
    quantity INT NOT NULL COMMENT 'Cantidad disponible',
    category VARCHAR(50) NOT NULL COMMENT 'Categoría del producto',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha de creación',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Fecha de actualización',
    INDEX idx_category (category),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabla de productos del sistema';

-- Insertar datos de ejemplo
INSERT INTO products (name, quantity, category) VALUES 
('Laptop Dell XPS 13', 25, 'Electrónica'),
('Mouse Logitech MX Master', 45, 'Accesorios'),
('Monitor LG 27 pulgadas', 15, 'Electrónica'),
('Teclado Mecánico Corsair', 30, 'Accesorios'),
('Webcam HD 1080p', 12, 'Accesorios'),
('Micrófono Condenser', 8, 'Audio'),
('Silla Gamer', 5, 'Muebles'),
('Escritorio Gaming', 3, 'Muebles');
