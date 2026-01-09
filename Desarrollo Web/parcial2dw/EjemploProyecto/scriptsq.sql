CREATE DATABASE reparaciones CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE reparaciones;

CREATE TABLE reparaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    marca_modelo VARCHAR(100) NOT NULL,
    problema TEXT NOT NULL,
    costo DECIMAL(10,2) DEFAULT NULL,
    fecha_ingreso DATE NOT NULL,
    estado ENUM('Pendiente', 'En reparación', 'Listo para entregar', 'Entregado') DEFAULT 'Pendiente',
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Datos de ejemplo
INSERT INTO reparaciones (nombre_cliente, telefono, tipo, marca_modelo, problema, costo, fecha_ingreso, estado) VALUES
('Juan Pérez', '1122334455', 'Celular', 'Samsung A52', 'Pantalla rota', 25000.00, '2025-11-20', 'En reparación'),
('María Gómez', '987654321', 'Notebook', 'Lenovo Ideapad', 'No enciende', NULL, '2025-11-25', 'Pendiente'),
('Carlos López', '1155667788', 'Tablet', 'iPad Air', 'Batería hinchada', 35000.00, '2025-11-15', 'Listo para entregar');