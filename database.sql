CREATE DATABASE IF NOT EXISTS carcel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE carcel_db;

CREATE TABLE IF NOT EXISTS personal (
    id_personal INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(120) NOT NULL,
    ci VARCHAR(30) NOT NULL UNIQUE,
    fecha_nacimiento DATE NULL,
    genero VARCHAR(20) NULL,
    telefono VARCHAR(30) NULL,
    direccion VARCHAR(180) NULL,
    correo VARCHAR(120) NULL,
    cargo VARCHAR(80) NOT NULL,
    area_trabajo VARCHAR(80) NULL,
    turno VARCHAR(40) NOT NULL,
    fecha_ingreso DATE NOT NULL,
    estado ENUM('Activo','Inactivo','Suspendido') NOT NULL DEFAULT 'Activo',
    usuario VARCHAR(60) NULL,
    password_hash VARCHAR(255) NULL,
    rol VARCHAR(60) NOT NULL,
    observaciones TEXT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO personal
(nombre_completo, ci, fecha_nacimiento, genero, telefono, direccion, correo, cargo, area_trabajo, turno, fecha_ingreso, estado, usuario, password_hash, rol, observaciones)
VALUES
('Juan Carlos Mamani', '1234567', '1990-05-12', 'Masculino', '76543210', 'Av. Principal #123', 'juan@example.com', 'Guardia penitenciario', 'Seguridad', 'Mañana', '2023-02-10', 'Activo', 'jmamani', '$2y$10$ejemplo_hash', 'Guardia', 'Registro de prueba')
ON DUPLICATE KEY UPDATE ci = ci;
