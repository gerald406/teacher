-- =====================================================
-- Sistema de Convocatoria Docente
-- Base de Datos - Schema
-- =====================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS convocatoria_docente 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE convocatoria_docente;

-- =====================================================
-- Tabla de sesiones para CodeIgniter
-- =====================================================
CREATE TABLE IF NOT EXISTS ci_sessions (
    id VARCHAR(128) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    timestamp INT(10) UNSIGNED DEFAULT 0 NOT NULL,
    data BLOB NOT NULL,
    KEY ci_sessions_timestamp (timestamp),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla de plazas convocadas
-- =====================================================
CREATE TABLE plazas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    formacion VARCHAR(200) NOT NULL,
    motivo VARCHAR(200) NOT NULL,
    programa_estudios VARCHAR(200) NOT NULL,
    estado ENUM('activa', 'cerrada', 'cancelada') DEFAULT 'activa',
    fecha_inicio DATE,
    fecha_cierre DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    INDEX idx_codigo (codigo),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla de usuarios del sistema
-- =====================================================
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    gmail VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre_completo VARCHAR(200) NOT NULL,
    rol ENUM('admin', 'evaluador', 'visualizador') DEFAULT 'evaluador',
    activo TINYINT(1) DEFAULT 1,
    ultimo_acceso TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    INDEX idx_gmail (gmail),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Configuración: asignación de usuarios a plazas
-- =====================================================
CREATE TABLE configuracion (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    plaza_id INT NOT NULL,
    puede_editar TINYINT(1) DEFAULT 1,
    puede_publicar TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (plaza_id) REFERENCES plazas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_usuario_plaza (usuario_id, plaza_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_plaza (plaza_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla de postulantes
-- =====================================================
CREATE TABLE postulantes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    dni VARCHAR(20) NOT NULL,
    apellidos_nombres VARCHAR(200) NOT NULL,
    plaza_id INT NOT NULL,
    expediente VARCHAR(50),
    folios VARCHAR(50),
    celular VARCHAR(20),
    email VARCHAR(100),
    estado ENUM('registrado', 'evaluado', 'descalificado') DEFAULT 'registrado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (plaza_id) REFERENCES plazas(id) ON DELETE RESTRICT,
    UNIQUE KEY unique_dni_plaza (dni, plaza_id),
    INDEX idx_dni (dni),
    INDEX idx_plaza (plaza_id),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla de resultados (preliminares y finales)
-- =====================================================
CREATE TABLE resultados (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    postulante_id INT NOT NULL,
    puntaje DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    puntaje_academico DECIMAL(5,2) NULL,
    puntaje_profesional DECIMAL(5,2) NULL,
    condicion ENUM('apto', 'no_apto', 'observado') DEFAULT 'apto',
    observacion TEXT,
    tipo_resultado ENUM('borrador', 'preliminar', 'final') DEFAULT 'borrador',
    estado_bloqueo TINYINT(1) DEFAULT 0,
    fecha_publicacion TIMESTAMP NULL,
    publicado_por INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    FOREIGN KEY (postulante_id) REFERENCES postulantes(id) ON DELETE CASCADE,
    FOREIGN KEY (publicado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    UNIQUE KEY unique_postulante_tipo (postulante_id, tipo_resultado),
    INDEX idx_postulante (postulante_id),
    INDEX idx_tipo (tipo_resultado),
    INDEX idx_bloqueo (estado_bloqueo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla de auditoría (registro de acciones importantes)
-- =====================================================
CREATE TABLE auditoria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    accion VARCHAR(100) NOT NULL,
    tabla VARCHAR(50) NOT NULL,
    registro_id INT,
    datos_anteriores TEXT,
    datos_nuevos TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_usuario (usuario_id),
    INDEX idx_tabla (tabla),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
