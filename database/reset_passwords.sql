-- =====================================================
-- Resetear contraseñas de usuarios de prueba
-- =====================================================
-- Contraseña para todos: admin123
-- Hash generado con bcrypt cost 12
-- =====================================================

USE convocatoria_docente;

-- Actualizar contraseñas de todos los usuarios de prueba
UPDATE usuarios 
SET password = '$2y$12$UAx/PalkNp0DKu29GeRrK.C1D8pF6diNyWbqj6gbEhRIZVXyXyVdu' 
WHERE gmail IN ('admin@iestp.edu.pe', 'evaluador1@iestp.edu.pe', 'evaluador2@iestp.edu.pe');

-- Verificar los cambios
SELECT id, gmail, nombre_completo, rol, activo, 
       SUBSTRING(password, 1, 30) as hash_preview,
       LENGTH(password) as hash_length
FROM usuarios 
WHERE deleted_at IS NULL
ORDER BY id;
