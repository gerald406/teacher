<?php
// Script para activar permisos de publicación
require_once('index.php');

$CI =& get_instance();
$CI->load->database();
$CI->load->library('session');

echo "<h2>🔧 Activar Permisos de Publicación</h2>";
echo "<hr>";

// Obtener usuario actual
$usuario_id = $CI->session->userdata('usuario_id');
$usuario = $CI->db->get_where('usuarios', ['id' => $usuario_id])->row();

echo "<h3>👤 Usuario Actual</h3>";
echo "<ul>";
echo "<li><strong>ID:</strong> {$usuario->id}</li>";
echo "<li><strong>Gmail:</strong> {$usuario->gmail}</li>";
echo "<li><strong>Nombre:</strong> {$usuario->nombre_completo}</li>";
echo "<li><strong>Rol:</strong> {$usuario->rol}</li>";
echo "</ul>";

// Obtener todas las configuraciones del usuario
$configuraciones = $CI->db->get_where('configuracion', [
    'usuario_id' => $usuario_id,
    'deleted_at' => NULL
])->result();

echo "<h3>⚙️ Configuraciones Actuales</h3>";

if (empty($configuraciones)) {
    echo "<p style='color:red'>❌ No tienes configuraciones asignadas</p>";
} else {
    echo "<table border='1' cellpadding='10' style='border-collapse:collapse; width:100%;'>";
    echo "<tr style='background:#007bff; color:white;'>";
    echo "<th>Plaza ID</th><th>Código Plaza</th><th>Puede Editar</th><th>Puede Publicar</th><th>Acción</th>";
    echo "</tr>";
    
    foreach ($configuraciones as $config) {
        $plaza = $CI->db->get_where('plazas', ['id' => $config->plaza_id])->row();
        
        echo "<tr>";
        echo "<td>{$config->plaza_id}</td>";
        echo "<td><strong>{$plaza->codigo}</strong></td>";
        echo "<td>" . ($config->puede_editar ? '✅ SÍ' : '❌ NO') . "</td>";
        echo "<td>" . ($config->puede_publicar ? '✅ SÍ' : '❌ NO') . "</td>";
        echo "<td>";
        
        if (!$config->puede_publicar) {
            echo "<form method='post' style='display:inline;'>";
            echo "<input type='hidden' name='config_id' value='{$config->id}'>";
            echo "<button type='submit' name='activar_publicar' style='padding:5px 10px; background:#28a745; color:white; border:none; cursor:pointer;'>✅ Activar Publicar</button>";
            echo "</form>";
        } else {
            echo "<span style='color:green;'>✓ Activo</span>";
        }
        
        echo "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
}

// Procesar formulario
if (isset($_POST['activar_publicar'])) {
    $config_id = $_POST['config_id'];
    
    $CI->db->where('id', $config_id);
    if ($CI->db->update('configuracion', ['puede_publicar' => 1])) {
        echo "<div style='background:#d4edda; color:#155724; padding:15px; margin:20px 0; border:1px solid #c3e6cb; border-radius:5px;'>";
        echo "<strong>✅ Permiso de publicación activado exitosamente</strong>";
        echo "</div>";
        echo "<script>setTimeout(() => location.reload(), 1000);</script>";
    } else {
        echo "<div style='background:#f8d7da; color:#721c24; padding:15px; margin:20px 0; border:1px solid #f5c6cb; border-radius:5px;'>";
        echo "<strong>❌ Error al activar permiso</strong>";
        echo "</div>";
    }
}

echo "<hr>";
echo "<h3>🔗 Acciones</h3>";
echo "<ul>";
echo "<li><a href='" . base_url('configuracion') . "'>Ir a Configuración</a></li>";
echo "<li><a href='" . base_url('resultados') . "'>Ir a Resultados</a></li>";
echo "</ul>";
?>
