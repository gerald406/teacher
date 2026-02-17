-- =====================================================
-- Sistema de Convocatoria Docente
-- Datos de Prueba (Seeds)
-- =====================================================

USE convocatoria_docente;

-- =====================================================
-- Usuarios de prueba
-- Password: admin123 (hash bcrypt cost 12)
-- =====================================================
INSERT INTO usuarios (gmail, password, nombre_completo, rol, activo) VALUES
('admin@iestp.edu.pe', '$2y$12$UAx/PalkNp0DKu29GeRrK.C1D8pF6diNyWbqj6gbEhRIZVXyXyVdu', 'Administrador del Sistema', 'admin', 1),
('evaluador1@iestp.edu.pe', '$2y$12$UAx/PalkNp0DKu29GeRrK.C1D8pF6diNyWbqj6gbEhRIZVXyXyVdu', 'Juan Carlos Pérez López', 'evaluador', 1),
('evaluador2@iestp.edu.pe', '$2y$12$UAx/PalkNp0DKu29GeRrK.C1D8pF6diNyWbqj6gbEhRIZVXyXyVdu', 'María Elena Rodríguez García', 'evaluador', 1);

-- =====================================================
-- Plazas de ejemplo
-- =====================================================
INSERT INTO plazas (codigo, formacion, motivo, programa_estudios, estado, fecha_inicio, fecha_cierre) VALUES
('PLAZA-2026-001', 'Título Profesional en Ingeniería de Sistemas', 'Contratación por incremento de carga académica', 'Desarrollo de Sistemas de Información', 'activa', '2026-02-01', '2026-02-28'),
('PLAZA-2026-002', 'Título Profesional en Contabilidad', 'Reemplazo por licencia', 'Contabilidad', 'activa', '2026-02-01', '2026-02-28'),
('PLAZA-2026-003', 'Título Profesional en Enfermería', 'Contratación por incremento de carga académica', 'Enfermería Técnica', 'activa', '2026-02-01', '2026-02-28');

-- =====================================================
-- Configuración: Asignación de usuarios a plazas
-- =====================================================
INSERT INTO configuracion (usuario_id, plaza_id, puede_editar, puede_publicar) VALUES
(1, 1, 1, 1), -- Admin puede todo en plaza 1
(1, 2, 1, 1), -- Admin puede todo en plaza 2
(2, 1, 1, 0), -- Evaluador 1 puede editar plaza 1
(3, 2, 1, 0); -- Evaluador 2 puede editar plaza 2

-- =====================================================
-- Postulantes de ejemplo
-- =====================================================
INSERT INTO postulantes (dni, apellidos_nombres, plaza_id, expediente, folios, celular, email, estado) VALUES
-- Postulantes para PLAZA-2026-001 (Sistemas)
('12345678', 'GARCÍA LÓPEZ, CARLOS ALBERTO', 1, 'EXP-001-2026', '25', '987654321', 'carlos.garcia@email.com', 'registrado'),
('23456789', 'MARTÍNEZ SÁNCHEZ, ANA MARÍA', 1, 'EXP-002-2026', '30', '987654322', 'ana.martinez@email.com', 'registrado'),
('34567890', 'RODRÍGUEZ TORRES, LUIS FERNANDO', 1, 'EXP-003-2026', '28', '987654323', 'luis.rodriguez@email.com', 'registrado'),
('45678901', 'FERNÁNDEZ DÍAZ, PATRICIA ELENA', 1, 'EXP-004-2026', '22', '987654324', 'patricia.fernandez@email.com', 'registrado'),
('56789012', 'LÓPEZ RAMÍREZ, JORGE ANTONIO', 1, 'EXP-005-2026', '35', '987654325', 'jorge.lopez@email.com', 'registrado'),

-- Postulantes para PLAZA-2026-002 (Contabilidad)
('67890123', 'GONZÁLEZ PÉREZ, ROSA MARÍA', 2, 'EXP-006-2026', '27', '987654326', 'rosa.gonzalez@email.com', 'registrado'),
('78901234', 'HERNÁNDEZ CASTRO, MIGUEL ÁNGEL', 2, 'EXP-007-2026', '31', '987654327', 'miguel.hernandez@email.com', 'registrado'),
('89012345', 'DÍAZ MORALES, CARMEN LUCÍA', 2, 'EXP-008-2026', '29', '987654328', 'carmen.diaz@email.com', 'registrado'),

-- Postulantes para PLAZA-2026-003 (Enfermería)
('90123456', 'TORRES VARGAS, SANDRA PATRICIA', 3, 'EXP-009-2026', '26', '987654329', 'sandra.torres@email.com', 'registrado'),
('01234567', 'RAMÍREZ FLORES, EDUARDO JOSÉ', 3, 'EXP-010-2026', '33', '987654330', 'eduardo.ramirez@email.com', 'registrado');

-- =====================================================
-- Resultados de ejemplo (borradores)
-- =====================================================
INSERT INTO resultados (usuario_id, postulante_id, puntaje, puntaje_academico, puntaje_profesional, condicion, observacion, tipo_resultado, estado_bloqueo) VALUES
-- Resultados para plaza 1 (evaluados por usuario 2)
(2, 1, 85.50, 45.00, 40.50, 'apto', NULL, 'borrador', 0),
(2, 2, 92.00, 48.00, 44.00, 'apto', NULL, 'borrador', 0),
(2, 3, 78.25, 40.00, 38.25, 'apto', NULL, 'borrador', 0),
(2, 4, 65.00, 35.00, 30.00, 'no_apto', 'No cumple con el puntaje mínimo requerido', 'borrador', 0),
(2, 5, 88.75, 46.00, 42.75, 'apto', NULL, 'borrador', 0),

-- Resultados para plaza 2 (evaluados por usuario 3)
(3, 6, 90.00, 47.00, 43.00, 'apto', NULL, 'borrador', 0),
(3, 7, 82.50, 42.00, 40.50, 'apto', NULL, 'borrador', 0),
(3, 8, 95.25, 50.00, 45.25, 'apto', NULL, 'borrador', 0);
