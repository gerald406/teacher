<?php
/**
 * Generador de contraseñas hash para CodeIgniter
 * Ejecutar desde línea de comandos o navegador
 */

// Contraseña a encriptar
$password = 'admin123';

// Generar hash con bcrypt (cost 12)
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

echo "==============================================\n";
echo "Generador de Contraseñas Hash\n";
echo "==============================================\n\n";
echo "Contraseña original: {$password}\n";
echo "Hash generado:\n{$hash}\n\n";
echo "==============================================\n";
echo "SQL para actualizar en la base de datos:\n";
echo "==============================================\n\n";
echo "UPDATE usuarios SET password = '{$hash}' WHERE gmail = 'admin@iestp.edu.pe';\n\n";

// Verificar que el hash funciona
if (password_verify($password, $hash)) {
    echo "✓ Verificación exitosa: El hash es válido\n\n";
} else {
    echo "✗ Error: El hash no es válido\n\n";
}
?>
