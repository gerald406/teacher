-- =====================================================
-- Actualizar contraseña del administrador
-- =====================================================
-- Contraseña: admin123
-- Hash generado con bcrypt cost 12
-- =====================================================

USE convocatoria_docente;

-- Actualizar contraseña del admin
UPDATE usuarios 
SET password = '$2y$12$UAx/PalkNp0DKu29GeRrK.C1D8pF6diNyWbqj6gbEhRIZVXyXyVdu' 
WHERE gmail = 'admin@iestp.edu.pe';

-- Verificar el cambio
SELECT id, gmail, nombre_completo, rol, activo, created_at 
FROM usuarios 
WHERE gmail = 'admin@iestp.edu.pe';
