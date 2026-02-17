<?php
/**
 * Script de prueba de actualización de contraseña
 * Ejecutar desde: http://localhost/teacher/test_update.php
 */

// Cargar CodeIgniter
require_once('index.php');

// Obtener instancia de CI
$CI =& get_instance();
$CI->load->database();
$CI->load->model('Usuario_model');

echo "<h2>Prueba de Actualización de Contraseña</h2>";
echo "<hr>";

if (isset($_POST['user_id']) && isset($_POST['new_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = $_POST['new_password'];
    
    echo "<h3>Procesando actualización...</h3>";
    echo "<p><strong>Usuario ID:</strong> {$user_id}</p>";
    echo "<p><strong>Contraseña ingresada:</strong> '{$new_password}'</p>";
    echo "<p><strong>Longitud:</strong> " . strlen($new_password) . " caracteres</p>";
    echo "<p><strong>Después de trim:</strong> '" . trim($new_password) . "'</p>";
    echo "<p><strong>Longitud después de trim:</strong> " . strlen(trim($new_password)) . " caracteres</p>";
    
    // Simular lo que hace el controlador
    $password_trimmed = trim($new_password);
    echo "<p><strong>¿Está vacío después de trim?</strong> " . (empty($password_trimmed) ? 'SÍ' : 'NO') . "</p>";
    
    if (!empty($password_trimmed)) {
        // Actualizar directamente
        $datos = array('password' => $password_trimmed);
        
        echo "<h4>Llamando a Usuario_model->actualizar()...</h4>";
        $resultado = $CI->Usuario_model->actualizar($user_id, $datos);
        
        if ($resultado) {
            echo "<p style='color: green;'>✓ Actualización exitosa en la base de datos</p>";
            
            // Verificar el hash generado
            $CI->db->where('id', $user_id);
            $usuario = $CI->db->get('usuarios')->row();
            
            echo "<h4>Hash generado en BD:</h4>";
            echo "<textarea style='width:100%; height:60px;'>{$usuario->password}</textarea>";
            
            // Probar verificación
            $verifica = password_verify($new_password, $usuario->password);
            echo "<p style='color: " . ($verifica ? 'green' : 'red') . "; font-size: 18px;'>";
            echo $verifica ? '✓ VERIFICACIÓN EXITOSA - La contraseña funciona!' : '✗ ERROR - La contraseña NO funciona';
            echo "</p>";
            
        } else {
            echo "<p style='color: red;'>✗ Error al actualizar</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠ Contraseña vacía, no se actualizará</p>";
    }
    
    echo "<hr>";
}

// Formulario
echo "<h3>Actualizar Contraseña de Usuario</h3>";
echo "<form method='post'>";
echo "<p>Usuario ID: <input type='number' name='user_id' value='2' required></p>";
echo "<p>Nueva Contraseña: <input type='text' name='new_password' value='admin123' required></p>";
echo "<p><input type='submit' value='Actualizar Contraseña'></p>";
echo "</form>";

echo "<hr>";
echo "<h3>Usuarios actuales:</h3>";
$usuarios = $CI->db->get('usuarios')->result();
echo "<ul>";
foreach ($usuarios as $u) {
    echo "<li>ID: {$u->id} - {$u->gmail} - {$u->nombre_completo}</li>";
}
echo "</ul>";
?>
