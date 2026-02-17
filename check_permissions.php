<?php
// Script para verificar y asignar permisos de plaza
require_once('index.php');

$CI =& get_instance();
$CI->load->database();
$CI->load->library('session');

echo "<h2>🔍 Diagnóstico de Permisos - Postulante ID 32</h2>";
echo "<hr>";

// 1. Obtener información del postulante
$postulante = $CI->db->get_where('postulantes', ['id' => 32])->row();
if (!$postulante) {
    echo "<p style='color:red'>❌ Postulante ID 32 no encontrado</p>";
    exit;
}

echo "<h3>📋 Información del Postulante</h3>";
echo "<ul>";
echo "<li><strong>ID:</strong> {$postulante->id}</li>";
echo "<li><strong>DNI:</strong> {$postulante->dni}</li>";
echo "<li><strong>Nombres:</strong> {$postulante->apellidos_nombres}</li>";
echo "<li><strong>Plaza ID:</strong> {$postulante->plaza_id}</li>";
echo "</ul>";

// 2. Obtener información de la plaza
$plaza = $CI->db->get_where('plazas', ['id' => $postulante->plaza_id])->row();
echo "<h3>🏢 Información de la Plaza</h3>";
echo "<ul>";
echo "<li><strong>ID:</strong> {$plaza->id}</li>";
echo "<li><strong>Código:</strong> {$plaza->codigo}</li>";
echo "<li><strong>Formación:</strong> {$plaza->formacion}</li>";
echo "</ul>";

// 3. Obtener usuario actual
$usuario_id = $CI->session->userdata('usuario_id');
$usuario = $CI->db->get_where('usuarios', ['id' => $usuario_id])->row();

echo "<h3>👤 Usuario Actual (Logueado)</h3>";
echo "<ul>";
echo "<li><strong>ID:</strong> {$usuario->id}</li>";
echo "<li><strong>Gmail:</strong> {$usuario->gmail}</li>";
echo "<li><strong>Nombre:</strong> {$usuario->nombre_completo}</li>";
echo "<li><strong>Rol:</strong> {$usuario->rol}</li>";
echo "</ul>";

// 4. Verificar permisos en configuración
$config = $CI->db->get_where('configuracion', [
    'usuario_id' => $usuario_id,
    'plaza_id' => $postulante->plaza_id,
    'deleted_at' => NULL
])->row();

echo "<h3>⚙️ Configuración de Permisos</h3>";
if ($config) {
    echo "<p style='color:green'>✅ El usuario tiene asignación a esta plaza</p>";
    echo "<ul>";
    echo "<li><strong>Puede Editar:</strong> " . ($config->puede_editar ? 'SÍ' : 'NO') . "</li>";
    echo "<li><strong>Puede Publicar:</strong> " . ($config->puede_publicar ? 'SÍ' : 'NO') . "</li>";
    echo "</ul>";
    
    if (!$config->puede_editar) {
        echo "<p style='color:orange'>⚠️ El usuario NO tiene permiso de edición</p>";
        echo "<form method='post'>";
        echo "<button type='submit' name='activar_edicion' style='padding:10px 20px; background:#28a745; color:white; border:none; cursor:pointer;'>✅ Activar Permiso de Edición</button>";
        echo "</form>";
    }
} else {
    echo "<p style='color:red'>❌ El usuario NO tiene asignación a esta plaza</p>";
    echo "<form method='post'>";
    echo "<button type='submit' name='crear_asignacion' style='padding:10px 20px; background:#007bff; color:white; border:none; cursor:pointer;'>➕ Crear Asignación con Permisos</button>";
    echo "</form>";
}

// 5. Procesar formulario
if (isset($_POST['crear_asignacion'])) {
    $datos = [
        'usuario_id' => $usuario_id,
        'plaza_id' => $postulante->plaza_id,
        'puede_editar' => 1,
        'puede_publicar' => 1,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    if ($CI->db->insert('configuracion', $datos)) {
        echo "<p style='color:green; font-weight:bold'>✅ Asignación creada exitosamente. <a href=''>Recargar página</a></p>";
    } else {
        echo "<p style='color:red'>❌ Error al crear asignación</p>";
    }
}

if (isset($_POST['activar_edicion'])) {
    $CI->db->where('id', $config->id);
    if ($CI->db->update('configuracion', ['puede_editar' => 1])) {
        echo "<p style='color:green; font-weight:bold'>✅ Permiso de edición activado. <a href=''>Recargar página</a></p>";
    } else {
        echo "<p style='color:red'>❌ Error al activar permiso</p>";
    }
}

echo "<hr>";
echo "<h3>🔗 Acciones</h3>";
echo "<ul>";
echo "<li><a href='" . base_url('resultados/evaluar/32') . "'>Ir a Evaluar Postulante</a></li>";
echo "<li><a href='" . base_url('configuracion') . "'>Gestionar Configuración</a></li>";
echo "</ul>";
?>
