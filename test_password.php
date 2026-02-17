<?php
/**
 * Script de diagnóstico de contraseñas
 * Ejecutar desde: http://localhost/teacher/test_password.php
 */

// Cargar CodeIgniter
require_once('index.php');

// Obtener instancia de CI
$CI =& get_instance();
$CI->load->database();

echo "<h2>Diagnóstico de Contraseñas</h2>";
echo "<hr>";

// Obtener todos los usuarios
$query = $CI->db->get('usuarios');
$usuarios = $query->result();

echo "<h3>Usuarios en la base de datos:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Email</th><th>Nombre</th><th>Hash (primeros 30 chars)</th><th>Longitud Hash</th></tr>";

foreach ($usuarios as $user) {
    echo "<tr>";
    echo "<td>{$user->id}</td>";
    echo "<td>{$user->gmail}</td>";
    echo "<td>{$user->nombre_completo}</td>";
    echo "<td>" . substr($user->password, 0, 30) . "...</td>";
    echo "<td>" . strlen($user->password) . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>Prueba de Verificación:</h3>";

// Probar contraseña admin123
$test_password = 'admin123';
echo "<p><strong>Probando contraseña:</strong> {$test_password}</p>";

foreach ($usuarios as $user) {
    $verifica = password_verify($test_password, $user->password);
    $color = $verifica ? 'green' : 'red';
    $resultado = $verifica ? '✓ VÁLIDA' : '✗ INVÁLIDA';
    
    echo "<p style='color: {$color};'>";
    echo "<strong>{$user->gmail}:</strong> {$resultado}";
    echo "</p>";
}

echo "<hr>";
echo "<h3>Generar nuevo hash:</h3>";
echo "<form method='post'>";
echo "Contraseña: <input type='text' name='nueva_pass' value='admin123'>";
echo "<input type='submit' value='Generar Hash'>";
echo "</form>";

if (isset($_POST['nueva_pass'])) {
    $nueva = $_POST['nueva_pass'];
    $hash = password_hash($nueva, PASSWORD_BCRYPT, ['cost' => 12]);
    
    echo "<p><strong>Contraseña:</strong> {$nueva}</p>";
    echo "<p><strong>Hash generado:</strong></p>";
    echo "<textarea style='width:100%; height:60px;'>{$hash}</textarea>";
    
    // Verificar que funciona
    $verifica = password_verify($nueva, $hash);
    echo "<p style='color: " . ($verifica ? 'green' : 'red') . ";'>";
    echo "Verificación: " . ($verifica ? '✓ El hash funciona correctamente' : '✗ ERROR en el hash');
    echo "</p>";
    
    echo "<hr>";
    echo "<h4>SQL para actualizar usuario admin:</h4>";
    echo "<textarea style='width:100%; height:80px;'>";
    echo "UPDATE usuarios SET password = '{$hash}' WHERE gmail = 'admin@iestp.edu.pe';";
    echo "</textarea>";
}
?>
