
--Formulario de inscripción a evento tecnológico (iTECH)

CREATE DATABASE IF NOT EXISTS inscripciones_eventos_tech
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE inscripciones_eventos_tech;

-- TABLA: paises
DROP TABLE IF EXISTS paises;
CREATE TABLE paises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    UNIQUE KEY uk_paises_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- TABLA: areas_interes

DROP TABLE IF EXISTS areas_interes;
CREATE TABLE areas_interes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    UNIQUE KEY uk_areas_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- TABLA: inscriptores  (Datos del Inscriptor)

DROP TABLE IF EXISTS inscriptores;
CREATE TABLE inscriptores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    documento_identidad VARCHAR(20) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    sexo ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
    pais_residencia_id INT NOT NULL,
    nacionalidad VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    celular VARCHAR(20) NOT NULL,
    observaciones TEXT,
    hash_integridad VARCHAR(64) NOT NULL,
    firma_digital TEXT NOT NULL,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_inscriptores_documento (documento_identidad),
    UNIQUE KEY uk_inscriptores_correo (correo),
    KEY idx_inscriptores_pais (pais_residencia_id),
    CONSTRAINT fk_inscriptores_paises FOREIGN KEY (pais_residencia_id) REFERENCES paises(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA: inscriptor_areas  (relación N:M inscriptor <-> áreas de interés)

DROP TABLE IF EXISTS inscriptor_areas;
CREATE TABLE inscriptor_areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inscriptor_id INT NOT NULL,
    area_id INT NOT NULL,
    UNIQUE KEY uk_inscriptor_area (inscriptor_id, area_id),
    KEY idx_inscriptor_areas_inscriptor (inscriptor_id),
    KEY idx_inscriptor_areas_area (area_id),
    CONSTRAINT fk_inscriptor_areas_inscriptor FOREIGN KEY (inscriptor_id) REFERENCES inscriptores(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_inscriptor_areas_area FOREIGN KEY (area_id) REFERENCES areas_interes(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATOS INICIALES: paises

INSERT INTO paises (nombre) VALUES
('Panamá'), ('Colombia'), ('Costa Rica'), ('México'),
('Estados Unidos'), ('España'), ('Argentina'), ('Chile'),
('Perú'), ('Venezuela');

-- DATOS INICIALES: areas_interes


INSERT INTO areas_interes (nombre) VALUES
('Cloud Computing'),
('Big Data'),
('Desarrollo Móvil'),
('Ciberseguridad'),
('IoT (Internet de las Cosas)'),
('Machine Learning'),
('DevOps'),
('Python');
